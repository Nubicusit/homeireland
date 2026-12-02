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
        if (! Schema::hasTable('ads')) {
            Schema::create('ads', function (Blueprint $table) {
                $table->id();
                $table->tinyInteger('payment_status')->default(0);
                $table->tinyInteger('admin_pay')->default(0);
                $table->text('invoice')->nullable();
                $table->string('image')->nullable();
                $table->text('user_id')->nullable();
                $table->integer('ad_id')->nullable();
                $table->integer('price')->default(2);
                $table->integer('duration')->default(0);
                $table->text('url')->nullable();
                $table->string('status')->nullable();
                $table->tinyInteger('expired_status')->default(0);
                $table->text('button_text')->nullable();
                $table->text('button_url')->nullable();
                $table->string('created_by', 20)->default('user');
                $table->timestamp('expire_date')->nullable();
                $table->tinyInteger('expire_status')->default(0);
                $table->integer('plan_id')->nullable();
                $table->string('plan_name', 55)->nullable();
                $table->decimal('plan_price', 8, 2)->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};
