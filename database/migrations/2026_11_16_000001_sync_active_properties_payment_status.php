<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Ensures all existing active properties (status = 1) marked by admin
     * are synchronized with payment_status = 1 and admin_pay = 1 so they
     * display correctly on the public website.
     */
    public function up(): void
    {
        DB::table('properties')
            ->where('status', 1)
            ->update([
                'payment_status' => 1,
                'admin_pay' => 1,
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reversal needed for data normalization
    }
};
