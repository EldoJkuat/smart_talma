<?php

namespace App\Http\Controllers;

use App\Models\MpesaPaymentIntent;
use App\Models\Sale;
use App\Services\Sales\SaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MpesaController extends Controller
{
    public function __construct(private readonly SaleService $saleService)
    {
    }

    public function initiateStk(Sale $sale): RedirectResponse
    {
        $intent = $sale->mpesaIntent;

        if (! $intent || $intent->flow !== 'stk') {
            return back()->withErrors(['mpesa' => 'This sale is not waiting for an STK push.']);
        }

        $this->saleService->initiateMpesaIntent($intent);

        return back()->with('status', 'STK push sent. Ask the customer to complete payment on their phone.');
    }

    public function verifyTill(Request $request, Sale $sale): RedirectResponse
    {
        $data = $request->validate([
            'reference' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:1'],
            'phone_number' => ['nullable', 'string', 'max:20'],
        ]);

        $intent = $sale->mpesaIntent;

        if (! $intent || $intent->flow !== 'till') {
            return back()->withErrors(['mpesa' => 'This sale is not waiting for Till verification.']);
        }

        $this->saleService->verifyTillPayment($intent, $data);

        return back()->with('status', 'Till payment verified and applied to the sale.');
    }

    public function callback(Request $request): JsonResponse
    {
        $this->saleService->handleMpesaCallback($request->all());

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}
