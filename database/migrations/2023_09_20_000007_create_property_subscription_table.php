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
        if (! Schema::hasTable('property_subscription')) {
            Schema::create('property_subscription', function (Blueprint $table) {
            $table->increments('id');
            $table->string('Name', 255);
            $table->integer('Price');
            $table->integer('duration')->default(30);
            $table->string('status', 20)->default('charged');
            $table->tinyInteger('payment_mode')->default(1)->comment('0-inactive, 1-active');
            $table->timestamps();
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
        Schema::dropIfExists('property_subscription');
    }
};
