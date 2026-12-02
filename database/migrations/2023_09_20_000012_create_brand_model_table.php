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
        if (! Schema::hasTable('brand_model')) {
            Schema::create('brand_model', function (Blueprint $table) {
            $table->increments('id');
            $table->string('model_name', 200);
            $table->tinyInteger('brand_id');
            $table->integer('type_id');
            $table->boolean('status')->default(1);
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
        Schema::dropIfExists('brand_model');
    }
};
