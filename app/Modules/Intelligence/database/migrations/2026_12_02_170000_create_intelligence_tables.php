<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('intelligence_rules', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 80)->unique();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->string('severity', 20)->default('medium');
            $table->json('config')->nullable();
            $table->boolean('enabled')->default(true);
            $table->timestamps();
        });

        Schema::create('risk_signals', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('rule_key', 80)->index();
            $table->string('subject_type', 60);
            $table->unsignedBigInteger('subject_id');
            $table->string('severity', 20);
            $table->unsignedTinyInteger('score')->default(0);
            $table->text('explanation');
            $table->string('status', 20)->default('new');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_reason')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['subject_type', 'subject_id']);
            $table->index(['status', 'severity']);
            $table->index('created_at');
        });

        Schema::create('risk_signal_links', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('risk_signal_id')->constrained('risk_signals')->cascadeOnDelete();
            $table->string('linkable_type', 60);
            $table->unsignedBigInteger('linkable_id');
            $table->decimal('weight', 5, 2)->default(1);
            $table->timestamps();

            $table->index(['linkable_type', 'linkable_id']);
            $table->unique(['risk_signal_id', 'linkable_type', 'linkable_id'], 'risk_signal_links_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_signal_links');
        Schema::dropIfExists('risk_signals');
        Schema::dropIfExists('intelligence_rules');
    }
};
