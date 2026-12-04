<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('reference')->unique();
            $table->foreignId('reporter_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('idempotency_key')->unique();
            $table->string('fingerprint')->index();
            $table->string('status', 30)->default('draft')->index();
            $table->string('incident_type', 40);
            $table->string('normalized_number', 32)->nullable()->index();
            $table->foreignId('number_profile_id')->nullable()->constrained('numbers')->nullOnDelete();
            $table->dateTime('occurred_at')->nullable();
            $table->string('title');
            $table->text('description');
            $table->string('location')->nullable();
            $table->string('channel', 40)->nullable();
            $table->decimal('amount', 14, 2)->nullable();
            $table->string('currency', 8)->default('BDT');
            $table->string('contact_name')->nullable();
            $table->string('contact_email')->nullable()->index();
            $table->string('contact_phone', 32)->nullable();
            $table->timestamp('contact_verified_at')->nullable();
            $table->string('tracking_token')->nullable()->unique();
            $table->foreignId('duplicate_of_id')->nullable()->constrained('reports')->nullOnDelete();
            $table->unsignedInteger('duplicate_hits')->default(0);
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('triaged_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('report_drafts', function (Blueprint $table): void {
            $table->id();
            $table->string('token')->unique();
            $table->string('idempotency_key')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->json('data');
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('report_messages', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $table->string('sender_type', 20);
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('direction', 20)->default('inbound');
            $table->string('visibility', 20)->default('public');
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['report_id', 'visibility']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_messages');
        Schema::dropIfExists('report_drafts');
        Schema::dropIfExists('reports');
    }
};
