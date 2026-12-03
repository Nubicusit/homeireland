<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'unique_id', 'slot_type', 'post_in_language', 'building_name', 'landmark',
            'province', 'area', 'street', 'email', 'phone', 'transaction_type',
            'ownership_type', 'display_price', 'plot_area', 'plot_area_unit', 'banner_image',
            'latitude', 'longitude',
        ];
        $missing = array_diff($columns, Schema::getColumnListing('parking_slots'));

        if ($missing !== []) {
            Schema::table('parking_slots', function (Blueprint $table) use ($missing) {
                foreach ($missing as $column) {
                    $table->string($column)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        // Imported databases may already contain these listing fields and their data.
    }
};
