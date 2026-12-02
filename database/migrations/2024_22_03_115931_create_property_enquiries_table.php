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
        if (! Schema::hasTable('property_enquiries')) {
            Schema::create('property_enquiries', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name')->nullable();
                $table->string('phone', 20)->nullable();
                $table->string('email')->nullable();
                $table->text('message')->nullable();
                $table->tinyInteger('show_to_seller')->default(0);
                $table->tinyInteger('type')->nullable()->comment('1-ads, 2-property, 3-automobiles');
                $table->string('property_id', 250)->nullable();
                $table->tinyInteger('show')->default(0);
                $table->tinyInteger('vew_admin')->default(1);
                $table->tinyInteger('view_user')->default(1);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_enquiries');
    }
};
