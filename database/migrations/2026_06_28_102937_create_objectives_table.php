<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('objectives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_objective_id')
                ->nullable()
                ->references('id')
                ->on('objectives')
                ->nullOnDelete();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->enum('timeframe', ['weekly', 'monthly', 'yearly']);
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedTinyInteger('progress_percentage')->default(0);
            $table->enum('status', ['active', 'achieved', 'failed', 'paused'])->default('active');
            $table->enum('metric_type', ['manual', 'count', 'percentage'])->default('manual');
            $table->decimal('metric_target', 8, 2)->nullable();
            $table->decimal('metric_current', 8, 2)->default(0);
            $table->timestamps();

            $table->index(['user_id', 'status', 'timeframe']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('objectives');
    }
};