<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('energy_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('logged_date');
            $table->enum('level', ['low', 'medium', 'high']);
            $table->text('note')->nullable();

            $table->unique(['user_id', 'logged_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('energy_logs');
    }
};