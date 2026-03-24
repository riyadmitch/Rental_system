<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add deposit amount to houses
        Schema::table('houses', function (Blueprint $table) {
            $table->decimal('deposit_amount', 10, 2)->default(0)->after('rent_amount');
        });

        // Add deposit fields to tenants
        Schema::table('tenants', function (Blueprint $table) {
            $table->decimal('deposit_amount', 10, 2)->default(0)->after('move_in_date');
            $table->enum('deposit_status', ['unpaid', 'paid', 'refunded', 'partial_refund', 'forfeited'])->default('unpaid')->after('deposit_amount');
            $table->decimal('deposit_refund_amount', 10, 2)->nullable()->after('deposit_status');
            $table->text('deposit_refund_reason')->nullable()->after('deposit_refund_amount');
            $table->timestamp('deposit_paid_at')->nullable()->after('deposit_refund_reason');
            $table->timestamp('deposit_refunded_at')->nullable()->after('deposit_paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('houses', function (Blueprint $table) {
            $table->dropColumn('deposit_amount');
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn([
                'deposit_amount',
                'deposit_status',
                'deposit_refund_amount',
                'deposit_refund_reason',
                'deposit_paid_at',
                'deposit_refunded_at',
            ]);
        });
    }
};