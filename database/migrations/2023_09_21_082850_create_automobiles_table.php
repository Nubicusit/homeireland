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
        if (! Schema::hasTable('automobiles')) {
            Schema::create('automobiles', function (Blueprint $table) {
                $table->increments('id');
                $table->tinyInteger('main_cat')->default(0);
                $table->integer('user_id');
                $table->integer('type');
                $table->integer('brand');
                $table->integer('modal');
                $table->string('county', 50)->nullable();
                $table->string('city', 50)->nullable();
                $table->string('town', 50)->nullable();
                $table->string('eir_code', 20)->nullable();
                $table->tinyInteger('location_disp_flag')->nullable();
                $table->string('version', 20)->nullable();
                $table->string('year', 30)->nullable();
                $table->string('body_type', 30)->nullable();
                $table->string('fuel_type', 30)->default('');
                $table->string('transmission', 30)->nullable()->comment('1-manual,2-automatic');
                $table->string('engine_size', 30)->nullable();
                $table->string('color', 30)->nullable();
                $table->string('doors', 20)->nullable();
                $table->string('owners', 10)->nullable();
                $table->string('milage', 10)->nullable();
                $table->integer('price')->nullable();
                $table->string('duration', 30)->nullable();
                $table->date('tax_exp')->nullable();
                $table->date('nct_exp')->nullable();
                $table->text('description')->nullable();
                $table->text('main_image')->nullable();
                $table->text('Youtube_video_url')->nullable();
                $table->string('video_url', 50)->nullable();
                $table->text('view_count')->nullable();
                $table->text('status')->nullable();
                $table->tinyInteger('subcription_type')->default(0);
                $table->tinyInteger('payment_status')->default(0);
                $table->tinyInteger('admin_pay')->default(0);
                $table->timestamp('expire_date')->nullable();
                $table->tinyInteger('expire_status')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('automobiles');
    }
};
