<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            if (!Schema::hasColumn('companies', 'city')) {
                $table->string('city', 100)->nullable()->after('inn');
            }
            if (!Schema::hasColumn('companies', 'director')) {
                $table->string('director', 255)->nullable()->after('city');
            }
            if (!Schema::hasColumn('companies', 'industry')) {
                $table->string('industry', 255)->nullable()->after('director');
            }
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            foreach (['industry', 'director', 'city'] as $col) {
                if (Schema::hasColumn('companies', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
