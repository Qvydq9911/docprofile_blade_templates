<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (! Schema::hasColumn('documents', 'content')) {
                $table->text('content')->nullable();
            }
        });
    }

    public function down(): void
    {
        // не удаляем: колонка могла использоваться ранее
    }
};
