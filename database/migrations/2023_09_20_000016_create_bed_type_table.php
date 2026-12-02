<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (! Schema::hasTable('bed_type')) {
            Schema::create('bed_type', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('property_id');
            $table->string('bed_type_name', 20);
            $table->integer('rent');
            $table->boolean('en_suite')->default(0);
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('bed_type');
    }
};
