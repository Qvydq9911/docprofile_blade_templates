<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            if (! Schema::hasColumn('companies', 'inn')) {
                $table->string('inn', 12)->nullable()->after('name');
            }
        });

        Schema::table('documents', function (Blueprint $table) {
            if (! Schema::hasColumn('documents', 'number')) {
                $table->string('number')->nullable()->after('title');
            }
            if (! Schema::hasColumn('documents', 'type')) {
                $table->string('type')->nullable();
            }
            $hasFile = Schema::hasColumn('documents', 'file_path')
                || Schema::hasColumn('documents', 'path')
                || Schema::hasColumn('documents', 'file');
            if (! $hasFile) {
                $table->string('file_path')->nullable();
            }
        });
    }

    public function down(): void
    {
        // колонки могли существовать до миграции — ничего не удаляем
    }
};
