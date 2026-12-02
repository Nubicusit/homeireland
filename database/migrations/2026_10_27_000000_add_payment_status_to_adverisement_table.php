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
    public function up()
    {
        $table = Schema::hasTable('adverisement') ? 'adverisement' : (Schema::hasTable('Adverisement') ? 'Adverisement' : null);
        if ($table && ! Schema::hasColumn($table, 'payment_status')) {
            Schema::table($table, function (Blueprint $table) {
                $table->tinyInteger('payment_status')->default(1);
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $table = Schema::hasTable('adverisement') ? 'adverisement' : (Schema::hasTable('Adverisement') ? 'Adverisement' : null);
        if ($table && Schema::hasColumn($table, 'payment_status')) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('payment_status');
            });
        }
    }
};
