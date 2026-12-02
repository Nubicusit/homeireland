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
        if (! Schema::hasTable('item_views')) {
            Schema::create('item_views', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('property_id')->nullable();
                $table->bigInteger('type')->nullable();
                $table->bigInteger('count')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_views');
    }
};
