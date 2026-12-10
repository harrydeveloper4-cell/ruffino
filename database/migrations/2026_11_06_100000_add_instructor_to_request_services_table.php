<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('request_services', function (Blueprint $table) {
            $table->foreignId('instructor_id')
                ->nullable()
                ->after('service_id')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('request_services', function (Blueprint $table) {
            $table->dropConstrainedForeignId('instructor_id');
        });
    }
};
