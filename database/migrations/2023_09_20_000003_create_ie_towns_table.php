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
        if (! Schema::hasTable('ie_towns')) {
            Schema::create('ie_towns', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('name');
            $table->text('county');
            $table->bigInteger('county_id')->nullable();
            $table->text('status')->nullable();
            $table->text('created_at')->nullable();
            $table->text('updated_at')->nullable();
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
        Schema::dropIfExists('ie_towns');
    }
};
