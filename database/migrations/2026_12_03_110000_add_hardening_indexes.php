<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table): void {
            $table->index(['normalized_number', 'status', 'created_at'], 'reports_number_status_created_idx');
            $table->index(['fingerprint', 'created_at'], 'reports_fingerprint_created_idx');
            $table->index(['reporter_id', 'created_at'], 'reports_reporter_created_idx');
            $table->index(['status', 'created_at'], 'reports_status_created_idx');
        });

        Schema::table('audit_events', function (Blueprint $table): void {
            $table->index(['action', 'created_at'], 'audit_events_action_created_idx');
            $table->index('created_at', 'audit_events_created_at_idx');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->index(['status', 'updated_at'], 'users_status_updated_idx');
        });

        Schema::table('evidence_files', function (Blueprint $table): void {
            $table->index(['report_id', 'status'], 'evidence_files_report_status_idx');
        });

        Schema::table('webhook_deliveries', function (Blueprint $table): void {
            $table->index(['status', 'created_at'], 'webhook_deliveries_status_created_idx');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table): void {
            $table->dropIndex('reports_number_status_created_idx');
            $table->dropIndex('reports_fingerprint_created_idx');
            $table->dropIndex('reports_reporter_created_idx');
            $table->dropIndex('reports_status_created_idx');
        });

        Schema::table('audit_events', function (Blueprint $table): void {
            $table->dropIndex('audit_events_action_created_idx');
            $table->dropIndex('audit_events_created_at_idx');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex('users_status_updated_idx');
        });

        Schema::table('evidence_files', function (Blueprint $table): void {
            $table->dropIndex('evidence_files_report_status_idx');
        });

        Schema::table('webhook_deliveries', function (Blueprint $table): void {
            $table->dropIndex('webhook_deliveries_status_created_idx');
        });
    }
};
