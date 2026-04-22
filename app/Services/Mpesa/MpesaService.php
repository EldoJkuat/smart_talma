<?php

namespace App\Services\Mpesa;

use App\Models\MpesaPaymentIntent;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MpesaService
{
    public function stkPush(MpesaPaymentIntent $intent): array
    {
        if (! config('mpesa.enabled')) {
            return [
                'status' => 'simulated',
                'message' => 'M-Pesa integration is not enabled yet. Intent recorded for later activation.',
            ];
        }

        $phone = $this->formatPhoneNumber($intent->phone_number);
        if (! $phone) {
            throw new RuntimeException('A valid phone number is required for STK Push.');
        }

        $timestamp = now()->format('YmdHis');
        $shortCode = config('mpesa.business_short_code');
        $passkey = config('mpesa.passkey');

        $response = $this->http()
            ->post('/mpesa/stkpush/v1/processrequest', [
                'BusinessShortCode' => $shortCode,
                'Password' => base64_encode($shortCode.$passkey.$timestamp),
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => (int) round((float) $intent->requested_amount),
                'PartyA' => $phone,
                'PartyB' => $shortCode,
                'PhoneNumber' => $phone,
                'CallBackURL' => config('mpesa.callback_url'),
                'AccountReference' => $intent->sale->invoice_no,
                'TransactionDesc' => 'Talma sale '.$intent->sale->invoice_no,
            ])
            ->throw()
            ->json();

        Log::info('M-Pesa STK Push initiated', ['intent_id' => $intent->id, 'response' => $response]);

        return $response;
    }

    public function pullTransaction(array $payload): array
    {
        if (! config('mpesa.enabled') || ! config('mpesa.pull_transaction_enabled')) {
            return [
                'status' => 'manual',
                'message' => 'Pull Transaction API is not enabled. Use reference-based confirmation.',
                'payload' => $payload,
            ];
        }

        $response = $this->http()
            ->post('/pulltransactions/v1/query', $payload)
            ->throw()
            ->json();

        Log::info('M-Pesa pull transaction queried', ['payload' => $payload, 'response' => $response]);

        return $response;
    }

    protected function http(): PendingRequest
    {
        return Http::baseUrl(rtrim(config('mpesa.base_url'), '/'))
            ->acceptJson()
            ->withToken($this->accessToken());
    }

    protected function accessToken(): string
    {
        $response = Http::baseUrl(rtrim(config('mpesa.base_url'), '/'))
            ->withBasicAuth(config('mpesa.consumer_key'), config('mpesa.consumer_secret'))
            ->get('/oauth/v1/generate', ['grant_type' => 'client_credentials'])
            ->throw()
            ->json();

        return (string) ($response['access_token'] ?? '');
    }

    protected function formatPhoneNumber(?string $phone): ?string
    {
        if (! $phone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($digits, '0')) {
            return '254'.substr($digits, 1);
        }

        if (str_starts_with($digits, '7') || str_starts_with($digits, '1')) {
            return '254'.$digits;
        }

        return $digits ?: null;
    }
}
