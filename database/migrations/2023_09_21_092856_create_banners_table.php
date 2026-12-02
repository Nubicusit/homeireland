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
        if (! Schema::hasTable('banners')) {
            Schema::create('banners', function (Blueprint $table) {
                $table->id();
                $table->text('image')->nullable();
                $table->text('heading')->nullable();
                $table->text('dsecription')->nullable();
                $table->text('status')->nullable();
                $table->text('sort_order')->nullable();
                $table->text('page')->nullable();
                $table->text('button_text')->nullable();
                $table->text('url')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
