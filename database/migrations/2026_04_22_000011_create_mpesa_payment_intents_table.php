<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mpesa_payment_intents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('flow', 20);
            $table->string('status', 30)->default('pending');
            $table->decimal('requested_amount', 12, 2);
            $table->string('phone_number')->nullable();
            $table->string('merchant_request_id')->nullable();
            $table->string('checkout_request_id')->nullable();
            $table->string('mpesa_receipt')->nullable();
            $table->string('transaction_reference')->nullable();
            $table->json('provider_payload')->nullable();
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('status', 30)->default('completed')->after('reference');
            $table->string('provider', 30)->nullable()->after('status');
            $table->string('provider_reference')->nullable()->after('provider');
            $table->string('phone_number')->nullable()->after('provider_reference');
            $table->json('provider_payload')->nullable()->after('phone_number');
            $table->timestamp('verified_at')->nullable()->after('paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'provider',
                'provider_reference',
                'phone_number',
                'provider_payload',
                'verified_at',
            ]);
        });

        Schema::dropIfExists('mpesa_payment_intents');
    }
};
