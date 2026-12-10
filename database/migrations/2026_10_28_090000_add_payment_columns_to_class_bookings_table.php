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
        Schema::table('class_bookings', function (Blueprint $table) {
            $table->string('merchant_type')->nullable()->after('preferred_contact');
            $table->string('transaction_id')->nullable()->after('merchant_type');
            $table->string('payment_status')->default('pending')->after('transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('class_bookings', function (Blueprint $table) {
            $table->dropColumn(['merchant_type', 'transaction_id', 'payment_status']);
        });
    }
};
