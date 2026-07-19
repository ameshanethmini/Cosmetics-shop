<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('deposit_slip_path')->nullable()->after('payment_status');
            $table->timestamp('deposit_slip_approved_at')->nullable()->after('deposit_slip_path');
            $table->foreignId('deposit_slip_approved_by')->nullable()->after('deposit_slip_approved_at')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['deposit_slip_approved_by']);
            $table->dropColumn(['deposit_slip_path', 'deposit_slip_approved_at', 'deposit_slip_approved_by']);
        });
    }
};
