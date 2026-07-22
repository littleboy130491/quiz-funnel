<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('branching_rules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $table->foreignId('step_id')->constrained()->cascadeOnDelete();
            $table->json('conditions');
            $table->foreignId('target_step_id')->constrained('steps')->cascadeOnDelete();
            $table->unsignedInteger('priority')->default(0);
            $table->timestamps();
        });

        Schema::create('scoring_rules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('choice_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('category');
            $table->string('operation')->default('add');
            $table->decimal('points', 10, 2)->default(0);
            $table->json('conditions')->nullable();
            $table->timestamps();
        });

        Schema::create('result_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('summary')->nullable();
            $table->json('rules');
            $table->unsignedInteger('priority')->default(0);
            $table->json('content')->nullable();
            $table->json('next_actions')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('result_profiles');
        Schema::dropIfExists('scoring_rules');
        Schema::dropIfExists('branching_rules');
    }
};
