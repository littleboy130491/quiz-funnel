<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('status')->default('draft');
            $table->json('branding')->nullable();
            $table->foreignId('published_version_id')->nullable();
            $table->timestamps();
        });

        Schema::create('quiz_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version_number');
            $table->json('snapshot');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('published_by')->nullable();
            $table->timestamps();
            $table->unique(['quiz_id', 'version_number']);
        });

        Schema::create('sections', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('progress_mode')->nullable();
            $table->timestamps();
        });

        Schema::create('steps', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type');
            $table->string('title')->nullable();
            $table->text('body')->nullable();
            $table->json('settings')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('counts_toward_progress')->default(true);
            $table->timestamps();
        });

        Schema::create('questions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('step_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('label');
            $table->text('help_text')->nullable();
            $table->json('validation')->nullable();
            $table->boolean('is_required')->default(false);
            $table->timestamps();
        });

        Schema::create('choices', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('value');
            $table->text('description')->nullable();
            $table->string('media_path')->nullable();
            $table->json('score')->nullable();
            $table->foreignId('branch_to_step_id')->nullable()->constrained('steps')->nullOnDelete();
            $table->boolean('is_exclusive')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('choices');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('steps');
        Schema::dropIfExists('sections');
        Schema::dropIfExists('quiz_versions');
        Schema::dropIfExists('quizzes');
    }
};
