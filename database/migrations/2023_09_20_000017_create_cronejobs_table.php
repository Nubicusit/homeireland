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
        if (! Schema::hasTable('cronejobs')) {
            Schema::create('cronejobs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('cronejobdate', 10)->nullable();
            $table->tinyInteger('status')->default(0);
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
        Schema::dropIfExists('cronejobs');
    }
};
