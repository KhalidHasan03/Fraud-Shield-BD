<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('numbers', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('normalized', 32)->unique();
            $table->string('masked', 32);
            $table->string('type', 24)->default('mobile');
            $table->string('operator', 32)->nullable();
            $table->string('status', 24)->default('no_reports')->index();
            $table->unsignedInteger('report_count')->default(0);
            $table->unsignedInteger('verified_report_count')->default(0);
            $table->timestamp('last_reported_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('number_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('number_id')->constrained('numbers')->cascadeOnDelete();
            $table->string('event_type', 40);
            $table->string('from_status', 24)->nullable();
            $table->string('to_status', 24)->nullable();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('summary')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['number_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('number_events');
        Schema::dropIfExists('numbers');
    }
};
