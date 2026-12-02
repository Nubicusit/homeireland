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
        if (! Schema::hasTable('properties')) {
            Schema::create('properties', function (Blueprint $table) {
                $table->increments('id');
                $table->tinyInteger('main_cat')->index();
                $table->integer('user_id')->default(0);
                $table->string('county', 20)->nullable();
                $table->string('city', 20)->nullable();
                $table->string('town', 20)->nullable();
                $table->string('street', 20)->nullable();
                $table->string('eir_code', 20)->nullable();
                $table->tinyInteger('location_disp_flag')->default(0);
                $table->string('Longitude', 30)->nullable();
                $table->string('Latitude', 30)->nullable();
                $table->tinyInteger('for_let_sale')->default(0);
                $table->integer('price')->nullable();
                $table->integer('price_sale')->default(0);
                $table->tinyInteger('auction')->default(0);
                $table->text('auction_date')->nullable();
                $table->text('auction_location')->nullable();
                $table->string('price_type', 20)->nullable();
                $table->string('selling_type', 20)->nullable();
                $table->tinyInteger('price_on_app')->default(0);
                $table->string('floor_area', 20)->nullable();
                $table->string('unit', 20)->nullable();
                $table->string('tax', 20)->nullable();
                $table->string('space', 20)->nullable();
                $table->tinyInteger('price_apn')->default(0);
                $table->string('property_type', 20)->nullable();
                $table->date('Available_from')->nullable();
                $table->date('Available_to')->nullable();
                $table->string('av_for', 20)->nullable();
                $table->integer('no_tenants')->nullable();
                $table->tinyInteger('Owner_occupied')->default(0);
                $table->tinyInteger('one_person')->default(0);
                $table->string('Preference', 20)->nullable();
                $table->integer('Single_Bedrooms')->nullable();
                $table->integer('Double_Bedrooms')->nullable();
                $table->integer('Twin_Bedrooms')->nullable();
                $table->integer('total_rooms')->nullable();
                $table->integer('Bathrooms')->nullable();
                $table->string('BER', 20)->nullable();
                $table->string('BER_NO', 20)->nullable();
                $table->tinyInteger('ber_no_avl')->default(0);
                $table->tinyInteger('Access')->default(1);
                $table->string('Minimum_lease', 20)->nullable();
                $table->string('furnishing', 20)->nullable();
                $table->text('facilities')->nullable();
                $table->text('description')->nullable();
                $table->text('feature')->nullable();
                $table->string('main_image', 255)->nullable();
                $table->string('video_url', 100)->nullable();
                $table->string('Youtube_video_url', 200)->nullable();
                $table->string('rent_coll', 20)->nullable();
                $table->tinyInteger('status')->default(0);
                $table->tinyInteger('payment_status')->default(0);
                $table->tinyInteger('subcription_type')->default(2)->comment('1-ftrd,2-std,3-5lt,4-10st,5-15st');
                $table->tinyInteger('admin_pay')->default(0);
                $table->text('invoice')->nullable();
                $table->tinyInteger('expire_status')->default(0);
                $table->timestamp('expire_date')->nullable();
                $table->integer('view_count')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
