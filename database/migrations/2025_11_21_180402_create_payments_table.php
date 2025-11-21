<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->cascadeOnDelete();
            $table->string('transaction_id')->nullable();
            $table->string('external_order_id')->nullable();
            $table->decimal('gross_amount', 12, 2)->default(0);
            $table->string('payment_type')->nullable();
            $table->enum('transaction_status', [
                'pending','settlement','capture','deny','cancel','expire','failure','refund'
            ])->default('pending');
            $table->enum('fraud_status', ['accept','deny','challenge'])
                  ->nullable();
            $table->string('va_bank')->nullable();
            $table->string('va_number')->nullable();
            $table->string('payment_code')->nullable();
            $table->timestamp('transaction_time')->nullable();
            $table->timestamp('settlement_time')->nullable();
            $table->string('signature_key')->nullable();
            $table->string('currency')->default('IDR');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
