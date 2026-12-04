<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partner_clients', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->nullOnDelete();
            $table->string('name', 180);
            $table->string('token_hash', 64)->nullable()->unique();
            $table->json('scopes');
            $table->json('ip_allowlist')->nullable();
            $table->string('webhook_url', 500)->nullable();
            $table->text('webhook_secret')->nullable();
            $table->unsignedInteger('rate_limit_per_minute')->default(30);
            $table->string('status', 20)->default('active')->index();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('partner_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('partner_client_id')->nullable()->constrained('partner_clients')->nullOnDelete();
            $table->string('method', 10);
            $table->string('path', 255);
            $table->unsignedSmallInteger('status_code');
            $table->string('request_id', 64)->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->string('idempotency_key', 120)->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['partner_client_id', 'created_at']);
        });

        Schema::create('partner_operations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('partner_client_id')->constrained('partner_clients')->cascadeOnDelete();
            $table->string('endpoint', 120);
            $table->string('idempotency_key', 120);
            $table->string('request_hash', 64);
            $table->json('response_body');
            $table->unsignedSmallInteger('status_code');
            $table->timestamps();

            $table->unique(
                ['partner_client_id', 'endpoint', 'idempotency_key'],
                'partner_operations_unique',
            );
        });

        Schema::create('webhook_deliveries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('partner_client_id')->constrained('partner_clients')->cascadeOnDelete();
            $table->ulid('delivery_id')->unique();
            $table->string('event', 60)->index();
            $table->string('url', 500);
            $table->string('status', 20)->default('pending')->index();
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('next_attempt_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });

        Schema::create('integration_authorizations', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('provider', 40)->index();
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->nullOnDelete();
            $table->string('status', 20)->default('pending')->index();
            $table->string('authorization_reference', 120);
            $table->json('scopes')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('authorized_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(
                ['provider', 'authorization_reference'],
                'integration_authorizations_unique',
            );
        });

        Schema::table('reports', function (Blueprint $table): void {
            $table->foreignId('partner_client_id')
                ->nullable()
                ->after('reporter_id')
                ->constrained('partner_clients')
                ->nullOnDelete();
            $table->string('external_reference', 120)->nullable()->after('idempotency_key');

            $table->unique(
                ['partner_client_id', 'external_reference'],
                'reports_partner_external_unique',
            );
        });

        Schema::table('case_referrals', function (Blueprint $table): void {
            $table->string('external_reference', 120)->nullable()->after('summary');
        });
    }

    public function down(): void
    {
        Schema::table('case_referrals', function (Blueprint $table): void {
            $table->dropColumn('external_reference');
        });

        Schema::table('reports', function (Blueprint $table): void {
            $table->dropUnique('reports_partner_external_unique');
            $table->dropConstrainedForeignId('partner_client_id');
            $table->dropColumn('external_reference');
        });

        Schema::dropIfExists('integration_authorizations');
        Schema::dropIfExists('webhook_deliveries');
        Schema::dropIfExists('partner_operations');
        Schema::dropIfExists('partner_requests');
        Schema::dropIfExists('partner_clients');
    }
};
