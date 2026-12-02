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
        if (! Schema::hasTable('amenities_on_properties')) {
            Schema::create('amenities_on_properties', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('property_id')->nullable();
                $table->bigInteger('amenity_id')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('amenities_on_properties');
    }
};
