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
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('status');
            $table->string('va_number')->nullable()->after('payment_method');
            $table->string('bill_key')->nullable()->after('va_number');
            $table->string('biller_code')->nullable()->after('bill_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'va_number', 'bill_key', 'biller_code']);
        });
    }
};
