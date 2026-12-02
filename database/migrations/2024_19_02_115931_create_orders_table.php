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
        if (! Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->string('unique_id', 50)->nullable();
                $table->text('invoice')->nullable();
                $table->string('token', 36);
                $table->string('type', 20)->default('');
                $table->string('state', 20)->default('');
                $table->tinyInteger('payment_status')->default(0);
                $table->string('category', 20)->nullable();
                $table->bigInteger('category_id')->nullable()->comment('primary key of category table');
                $table->decimal('amount', 10, 2);
                $table->char('currency', 3)->default('EUR');
                $table->decimal('outstanding_amount', 10, 2)->default(0);
                $table->string('capture_mode', 20)->default('');
                $table->string('checkout_url', 255)->default('');
                $table->string('enforce_challenge', 20)->default('');
                $table->unsignedBigInteger('customer_id');
                $table->string('order_id', 36);
                $table->unsignedBigInteger('add_id')->nullable();
                $table->timestamp('expire_date')->nullable();
                $table->timestamps();

                $table->foreign('customer_id', 'fk_customer_id')->references('id')->on('users');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
