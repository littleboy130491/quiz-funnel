<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ai_generation_jobs', function (Blueprint $table): void {
            $table->id();
            $table->string('task_type');
            $table->string('status')->default('queued');
            $table->foreignId('requested_by')->nullable();
            $table->json('input')->nullable();
            $table->json('output')->nullable();
            $table->text('error')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('usage_logs', function (Blueprint $table): void {
            $table->id();
            $table->string('provider');
            $table->string('model')->nullable();
            $table->string('task_type');
            $table->unsignedInteger('prompt_tokens')->default(0);
            $table->unsignedInteger('completion_tokens')->default(0);
            $table->decimal('estimated_cost', 12, 6)->default(0);
            $table->string('status');
            $table->string('related_type')->nullable();
            $table->unsignedBigInteger('related_id')->nullable();
            $table->timestamps();
        });

        Schema::create('notification_templates', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('quiz_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('trigger_type');
            $table->string('subject');
            $table->text('body');
            $table->json('variables')->nullable();
            $table->boolean('enabled')->default(true);
            $table->timestamps();
        });

        Schema::create('email_delivery_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('submission_id')->nullable()->constrained()->nullOnDelete();
            $table->string('recipient');
            $table->string('status');
            $table->json('provider_response')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('actor_id')->nullable();
            $table->string('action');
            $table->string('entity_type')->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('summary')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('email_delivery_logs');
        Schema::dropIfExists('notification_templates');
        Schema::dropIfExists('usage_logs');
        Schema::dropIfExists('ai_generation_jobs');
    }
};
