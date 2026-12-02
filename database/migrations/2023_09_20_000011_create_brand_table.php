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
        if (! Schema::hasTable('brand')) {
            Schema::create('brand', function (Blueprint $table) {
            $table->increments('id');
            $table->string('brand_name', 200);
            $table->integer('type_id');
            $table->boolean('status');
            $table->date('created_at')->nullable();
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
        Schema::dropIfExists('brand');
    }
};
