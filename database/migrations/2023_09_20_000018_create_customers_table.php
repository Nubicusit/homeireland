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
        if (! Schema::hasTable('customers')) {
            Schema::create('customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('payment_status')->default(0);
            $table->string('full_name', 255)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 255);
            $table->text('address')->nullable();
            $table->text('order_id')->nullable()->comment('order table primary key');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();

            if (Schema::hasTable('users')) {
                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            }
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
        Schema::dropIfExists('customers');
    }
};
