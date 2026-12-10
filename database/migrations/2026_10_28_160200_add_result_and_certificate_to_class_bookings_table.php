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
            $table->string('result_grade')->nullable()->after('payment_status');
            $table->text('result_remarks')->nullable()->after('result_grade');
            $table->string('certificate_path')->nullable()->after('result_remarks');
            $table->string('certificate_name')->nullable()->after('certificate_path');
            $table->timestamp('result_published_at')->nullable()->after('certificate_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('class_bookings', function (Blueprint $table) {
            $table->dropColumn([
                'result_grade',
                'result_remarks',
                'certificate_path',
                'certificate_name',
                'result_published_at',
            ]);
        });
    }
};
