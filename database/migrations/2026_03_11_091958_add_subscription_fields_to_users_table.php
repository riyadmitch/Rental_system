<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'subscription_status')) {
                $table->enum('subscription_status', ['trial', 'active', 'expired', 'suspended'])->default('trial')->after('is_active');
            }
            if (!Schema::hasColumn('users', 'subscription_plan')) {
                $table->enum('subscription_plan', ['monthly', 'yearly'])->nullable()->after('subscription_status');
            }
            if (!Schema::hasColumn('users', 'subscription_expires_at')) {
                $table->date('subscription_expires_at')->nullable()->after('subscription_plan');
            }
            if (!Schema::hasColumn('users', 'subscription_transaction_code')) {
                $table->string('subscription_transaction_code')->nullable()->after('subscription_expires_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'subscription_status',
                'subscription_plan',
                'subscription_expires_at',
                'subscription_transaction_code',
            ]);
        });
    }
};