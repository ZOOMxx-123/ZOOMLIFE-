<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->decimal('calculated_score', 4, 2)->default(0.00);
            $table->decimal('manual_score', 4, 2)->nullable();
            // final_score calculé en PHP (GENERATED COLUMNS pas portable entre tous les drivers)
            $table->enum('mood', ['excellent', 'good', 'neutral', 'difficult', 'terrible'])->nullable();
            $table->enum('energy_morning', ['low', 'medium', 'high'])->default('medium');
            $table->unsignedSmallInteger('tasks_total')->default(0);
            $table->unsignedSmallInteger('tasks_completed')->default(0);
            $table->unsignedSmallInteger('tasks_critical_total')->default(0);
            $table->unsignedSmallInteger('tasks_critical_done')->default(0);
            $table->unsignedSmallInteger('time_scheduled')->default(0)->comment('minutes planifiées');
            $table->unsignedSmallInteger('time_completed')->default(0)->comment('minutes effectuées');
            $table->text('journal_positive')->nullable();
            $table->text('journal_improvement')->nullable();
            $table->text('journal_feeling')->nullable();
            $table->unsignedInteger('xp_gained_today')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_logs');
    }
};