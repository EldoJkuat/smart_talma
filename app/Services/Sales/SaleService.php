<?php

namespace App\Services\Sales;

use App\Models\Customer;
use App\Models\Ledger;
use App\Models\MpesaPaymentIntent;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Services\Mpesa\MpesaService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class SaleService
{
    public function __construct(private readonly MpesaService $mpesaService)
    {
    }

    public function create(array $payload, ?int $userId = null): Sale
    {
        return DB::transaction(function () use ($payload, $userId) {
            $discount = (float) ($payload['discount_amount'] ?? 0);
            $tax = (float) ($payload['tax_amount'] ?? 0);
            $paymentMethod = $payload['payment_method'] ?? null;
            $isMpesa = $paymentMethod === 'mpesa';
            $paid = $isMpesa ? 0 : (float) ($payload['paid_amount'] ?? 0);
            $subtotal = 0;
            $items = [];

            foreach ($payload['items'] as $row) {
                $product = Product::query()->findOrFail($row['product_id']);
                $quantity = (int) $row['quantity'];
                $price = (float) $row['price'];
                $lineTotal = $quantity * $price;

                $this->assertStockAvailable(
                    branchId: (int) $payload['branch_id'],
                    productId: $product->id,
                    quantity: $quantity,
                );

                $subtotal += $lineTotal;
                $items[] = compact('product', 'quantity', 'price', 'lineTotal');
            }

            $total = max(0, ($subtotal - $discount) + $tax);
            $balance = max(0, $total - $paid);
            $status = $isMpesa ? 'pending' : $this->resolvePaymentStatus($paid, $total);

            $sale = Sale::query()->create([
                'invoice_no' => $this->generateInvoiceNumber(),
                'branch_id' => $payload['branch_id'],
                'customer_id' => $payload['customer_id'] ?? null,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $tax,
                'total_amount' => $total,
                'paid_amount' => $paid,
                'balance' => $balance,
                'payment_status' => $status,
                'payment_method' => $paymentMethod,
                'notes' => $payload['notes'] ?? null,
                'user_id' => $userId,
            ]);

            foreach ($items as $row) {
                SaleItem::query()->create([
                    'sale_id' => $sale->id,
                    'product_id' => $row['product']->id,
                    'quantity' => $row['quantity'],
                    'price' => $row['price'],
                    'total' => $row['lineTotal'],
                ]);

                $stock = Stock::query()
                    ->where('branch_id', $payload['branch_id'])
                    ->where('product_id', $row['product']->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $stock->decrement('quantity', $row['quantity']);

                StockMovement::query()->create([
                    'stock_id' => $stock->id,
                    'product_id' => $row['product']->id,
                    'branch_id' => $payload['branch_id'],
                    'type' => 'out',
                    'quantity' => $row['quantity'],
                    'reference_type' => Sale::class,
                    'reference_id' => $sale->id,
                    'notes' => 'Sale '.$sale->invoice_no,
                ]);
            }

            if ($sale->customer_id) {
                $this->assertCreditLimit((int) $sale->customer_id, $balance);
            }

            if ($isMpesa) {
                $payment = Payment::query()->create([
                    'sale_id' => $sale->id,
                    'amount' => (float) ($payload['requested_payment_amount'] ?? $total),
                    'payment_method' => 'mpesa',
                    'reference' => $payload['reference'] ?? null,
                    'status' => 'pending',
                    'provider' => 'mpesa',
                    'phone_number' => $payload['mpesa_phone'] ?? null,
                ]);

                $intent = MpesaPaymentIntent::query()->create([
                    'sale_id' => $sale->id,
                    'payment_id' => $payment->id,
                    'flow' => $payload['mpesa_flow'] ?? 'stk',
                    'status' => 'pending',
                    'requested_amount' => (float) ($payload['requested_payment_amount'] ?? $total),
                    'phone_number' => $payload['mpesa_phone'] ?? null,
                    'transaction_reference' => $payload['reference'] ?? null,
                    'requested_at' => now(),
                ]);

                if ($intent->flow === 'stk') {
                    $this->initiateMpesaIntent($intent);
                }
            } elseif ($paid > 0) {
                $payment = Payment::query()->create([
                    'sale_id' => $sale->id,
                    'amount' => $paid,
                    'payment_method' => $payload['payment_method'] ?? 'cash',
                    'reference' => $payload['reference'] ?? null,
                    'status' => 'completed',
                    'paid_at' => now(),
                    'verified_at' => now(),
                ]);

                if ($sale->customer_id) {
                    Ledger::query()->create([
                        'customer_id' => $sale->customer_id,
                        'sale_id' => $sale->id,
                        'payment_id' => $payment->id,
                        'type' => 'credit',
                        'amount' => $paid,
                        'description' => 'Payment for invoice '.$sale->invoice_no,
                        'reference_no' => $payment->reference,
                        'entry_date' => now()->toDateString(),
                    ]);
                }
            }

            if ($sale->customer_id) {
                Ledger::query()->create([
                    'customer_id' => $sale->customer_id,
                    'sale_id' => $sale->id,
                    'type' => 'debit',
                    'amount' => $total,
                    'description' => 'Sale invoice '.$sale->invoice_no,
                    'reference_no' => $sale->invoice_no,
                    'entry_date' => now()->toDateString(),
                ]);
            }

            return $sale->load(['items.product', 'payments', 'customer', 'branch', 'mpesaIntent']);
        });
    }

    public function initiateMpesaIntent(MpesaPaymentIntent $intent): void
    {
        if ($intent->flow !== 'stk') {
            return;
        }

        $response = $this->mpesaService->stkPush($intent->loadMissing('sale'));

        $intent->update([
            'status' => ($response['ResponseCode'] ?? null) === '0' ? 'stk_sent' : ($response['status'] ?? 'pending'),
            'merchant_request_id' => $response['MerchantRequestID'] ?? $intent->merchant_request_id,
            'checkout_request_id' => $response['CheckoutRequestID'] ?? $intent->checkout_request_id,
            'provider_payload' => $response,
            'requested_at' => now(),
        ]);
    }

    public function verifyTillPayment(MpesaPaymentIntent $intent, array $payload): void
    {
        $response = $this->mpesaService->pullTransaction([
            'TransactionReference' => $payload['reference'],
            'ShortCode' => config('mpesa.till_number') ?: config('mpesa.business_short_code'),
            'Amount' => $payload['amount'],
            'PhoneNumber' => $payload['phone_number'] ?? $intent->phone_number,
        ]);

        $this->confirmMpesaIntent($intent, [
            'amount' => (float) $payload['amount'],
            'mpesa_receipt' => $payload['reference'],
            'phone_number' => $payload['phone_number'] ?? $intent->phone_number,
            'provider_payload' => $response,
        ]);
    }

    public function handleMpesaCallback(array $payload): void
    {
        $body = $payload['Body']['stkCallback'] ?? [];
        $checkoutRequestId = $body['CheckoutRequestID'] ?? null;

        if (! $checkoutRequestId) {
            return;
        }

        $intent = MpesaPaymentIntent::query()
            ->where('checkout_request_id', $checkoutRequestId)
            ->first();

        if (! $intent) {
            return;
        }

        $items = collect($body['CallbackMetadata']['Item'] ?? [])->mapWithKeys(function (array $item) {
            return [$item['Name'] => $item['Value'] ?? null];
        });

        if ((int) ($body['ResultCode'] ?? 1) !== 0) {
            $intent->update([
                'status' => 'failed',
                'provider_payload' => $payload,
            ]);

            $intent->payment?->update([
                'status' => 'failed',
                'provider_payload' => $payload,
            ]);

            return;
        }

        $this->confirmMpesaIntent($intent, [
            'amount' => (float) ($items['Amount'] ?? $intent->requested_amount),
            'mpesa_receipt' => $items['MpesaReceiptNumber'] ?? null,
            'phone_number' => (string) ($items['PhoneNumber'] ?? $intent->phone_number),
            'provider_payload' => $payload,
        ]);
    }

    public function confirmMpesaIntent(MpesaPaymentIntent $intent, array $data): void
    {
        DB::transaction(function () use ($intent, $data) {
            $intent->refresh();

            if ($intent->status === 'confirmed') {
                return;
            }

            $sale = $intent->sale()->lockForUpdate()->firstOrFail();
            $amount = (float) ($data['amount'] ?? $intent->requested_amount);
            $payment = $intent->payment()->firstOrFail();

            $payment->update([
                'amount' => $amount,
                'reference' => $data['mpesa_receipt'] ?? $payment->reference,
                'status' => 'completed',
                'provider' => 'mpesa',
                'provider_reference' => $data['mpesa_receipt'] ?? $payment->provider_reference,
                'phone_number' => $data['phone_number'] ?? $payment->phone_number,
                'provider_payload' => $data['provider_payload'] ?? $payment->provider_payload,
                'paid_at' => now(),
                'verified_at' => now(),
            ]);

            $newPaid = min((float) $sale->total_amount, (float) $sale->paid_amount + $amount);
            $sale->update([
                'paid_amount' => $newPaid,
                'balance' => max(0, (float) $sale->total_amount - $newPaid),
                'payment_status' => $this->resolvePaymentStatus($newPaid, (float) $sale->total_amount),
                'payment_method' => 'mpesa',
            ]);

            $intent->update([
                'status' => 'confirmed',
                'mpesa_receipt' => $data['mpesa_receipt'] ?? $intent->mpesa_receipt,
                'phone_number' => $data['phone_number'] ?? $intent->phone_number,
                'provider_payload' => $data['provider_payload'] ?? $intent->provider_payload,
                'confirmed_at' => now(),
            ]);

            if ($sale->customer_id) {
                Ledger::query()->create([
                    'customer_id' => $sale->customer_id,
                    'sale_id' => $sale->id,
                    'payment_id' => $payment->id,
                    'type' => 'credit',
                    'amount' => $amount,
                    'description' => 'M-Pesa payment for invoice '.$sale->invoice_no,
                    'reference_no' => $payment->reference,
                    'entry_date' => now()->toDateString(),
                ]);
            }
        });
    }

    protected function assertStockAvailable(int $branchId, int $productId, int $quantity): void
    {
        $stock = Stock::query()
            ->where('branch_id', $branchId)
            ->where('product_id', $productId)
            ->lockForUpdate()
            ->first();

        if (! $stock || $stock->quantity < $quantity) {
            throw new RuntimeException('Insufficient stock for the selected product.');
        }
    }

    protected function assertCreditLimit(int $customerId, float $newBalance): void
    {
        if ($newBalance <= 0) {
            return;
        }

        $customer = Customer::query()->findOrFail($customerId);
        $ledgerOutstanding = (float) $customer->ledgers()
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'debit' THEN amount ELSE -amount END), 0) as balance")
            ->value('balance');

        $outstanding = (float) $customer->opening_balance + $ledgerOutstanding;

        if (($outstanding + $newBalance) > (float) $customer->credit_limit) {
            throw new RuntimeException('Customer credit limit exceeded.');
        }
    }

    protected function resolvePaymentStatus(float $paid, float $total): string
    {
        if ($paid <= 0) {
            return 'unpaid';
        }

        if ($paid >= $total) {
            return 'paid';
        }

        return 'partial';
    }

    protected function generateInvoiceNumber(): string
    {
        return 'INV-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
    }
}
