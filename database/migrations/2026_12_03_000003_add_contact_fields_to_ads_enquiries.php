<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasSubject = Schema::hasColumn('ads_enquiries', 'subject');
        $hasStatus = Schema::hasColumn('ads_enquiries', 'status');

        if (!$hasSubject || !$hasStatus) {
            Schema::table('ads_enquiries', function (Blueprint $table) use ($hasSubject, $hasStatus) {
                if (!$hasSubject) {
                    $table->string('subject')->nullable();
                }
                if (!$hasStatus) {
                    $table->boolean('status')->default(true);
                }
            });
        }
    }

    public function down(): void
    {
        // Imported schemas can already contain these columns and their values.
    }
};
