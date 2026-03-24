<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Payment type - rent, deposit, both
            $table->enum('payment_type', ['rent', 'deposit', 'both'])->default('rent')->after('status');
            // Payment method - mpesa, cash
            $table->enum('payment_method', ['mpesa', 'cash'])->default('mpesa')->after('payment_type');
            // Cash payment fields
            $table->string('cash_request_id')->nullable()->after('payment_method');
            $table->string('receipt_number')->nullable()->after('cash_request_id');
            $table->string('collected_by')->nullable()->after('receipt_number');
            $table->text('payment_note')->nullable()->after('collected_by');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'payment_type',
                'payment_method',
                'cash_request_id',
                'receipt_number',
                'collected_by',
                'payment_note',
            ]);
        });
    }
};