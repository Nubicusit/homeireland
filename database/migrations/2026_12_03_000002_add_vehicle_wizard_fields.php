<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'aname' => 100,
            'main_id' => 10,
            'street' => 255,
            'invoice' => 255,
        ];
        $missing = array_diff_key($columns, array_flip(Schema::getColumnListing('automobiles')));

        if ($missing !== []) {
            Schema::table('automobiles', function (Blueprint $table) use ($missing) {
                foreach ($missing as $column => $length) {
                    $table->string($column, $length)->nullable();
                }
            });
        }

        if (DB::connection()->getDriverName() === 'mysql') {
            $brand = DB::selectOne("SHOW COLUMNS FROM automobiles LIKE 'brand'");
            if ($brand && str_contains(strtolower($brand->Type), 'int')) {
                Schema::table('automobiles', function (Blueprint $table) {
                    $table->string('brand', 255)->default('0')->change();
                });
            }
        }
    }

    public function down(): void
    {
        // Retain saved wizard values and columns inherited from imported databases.
    }
};
