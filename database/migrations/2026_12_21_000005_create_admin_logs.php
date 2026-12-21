<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('admin_logs')) {
            Schema::create('admin_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
                $table->string('action', 50);
                $table->string('target_type', 30)->nullable();
                $table->unsignedBigInteger('target_id')->nullable();
                $table->text('details')->nullable();
                $table->string('ip', 45)->nullable();
                $table->timestamps();
                $table->index(['action', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_logs');
    }
};
