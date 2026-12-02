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
        if (! Schema::hasTable('adverisement')) {
            Schema::create('adverisement', function (Blueprint $table) {
            $table->increments('id');
            $table->string('page_name', 50)->nullable();
            $table->string('position', 20)->nullable();
            $table->integer('duration')->default(30);
            $table->integer('price')->nullable();
            $table->decimal('Featured_price', 8, 2)->nullable();
            $table->decimal('Standard_price', 8, 2)->nullable();
            $table->boolean('standard_status')->default(1);
            $table->boolean('featured_status')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->boolean('payment_status')->default(1);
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
        Schema::dropIfExists('adverisement');
    }
};
