<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 100);
            $table->text('description');
            $table->string('icon', 50)->default('trophy');
            $table->string('color', 30)->default('#fbbf24');
            $table->json('condition')->comment('{type: tasks_completed, threshold: 100}');
            $table->enum('rarity', ['common', 'rare', 'epic', 'legendary'])->default('common');
            $table->unsignedSmallInteger('xp_reward')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('badges');
    }
};