<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MpesaPaymentIntent extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'payment_id',
        'flow',
        'status',
        'requested_amount',
        'phone_number',
        'merchant_request_id',
        'checkout_request_id',
        'mpesa_receipt',
        'transaction_reference',
        'provider_payload',
        'requested_at',
        'confirmed_at',
    ];

    protected $casts = [
        'requested_amount' => 'decimal:2',
        'provider_payload' => 'array',
        'requested_at' => 'datetime',
        'confirmed_at' => 'datetime',
    ];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
