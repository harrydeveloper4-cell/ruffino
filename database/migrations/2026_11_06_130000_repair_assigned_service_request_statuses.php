<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('request_services')
            ->whereNotNull('instructor_id')
            ->where('status', 'pending')
            ->update(['status' => 'assigned']);
    }

    public function down(): void
    {
        // Existing assignments must remain assigned when this data repair is rolled back.
    }
};
