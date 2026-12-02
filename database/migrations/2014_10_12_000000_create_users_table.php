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
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->bigInteger('phone')->nullable();
                $table->bigInteger('whatsapp')->nullable();
                $table->integer('code')->default(0);
                $table->integer('codew')->nullable();
                $table->text('address')->nullable();
                $table->string('role')->nullable();
                $table->string('status')->default('1');
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->string('image')->nullable();
                $table->string('verify_tocken', 30)->nullable();
                $table->string('verified')->nullable();
                $table->integer('is_admin')->nullable()->default(0);
                $table->text('premium')->nullable();
                $table->string('type_of_seller', 250)->default('property');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
