<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('quiz_version_id')->constrained()->restrictOnDelete();
            $table->string('public_token', 96)->unique();
            $table->string('status')->default('started');
            $table->unsignedBigInteger('current_step_id')->nullable();
            $table->json('respondent')->nullable();
            $table->json('result_snapshot')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('answers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('step_id');
            $table->unsignedBigInteger('question_id');
            $table->json('value')->nullable();
            $table->text('display_value')->nullable();
            $table->boolean('is_valid')->default(true);
            $table->timestamps();
            $table->unique(['submission_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('answers');
        Schema::dropIfExists('submissions');
    }
};
