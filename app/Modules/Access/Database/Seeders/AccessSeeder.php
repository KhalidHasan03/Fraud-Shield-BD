<?php

declare(strict_types=1);

namespace App\Modules\Access\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AccessSeeder extends Seeder
{
    /**
     * @var list<string>
     */
    private array $permissions = [
        'users.view', 'users.create', 'users.update', 'users.suspend', 'users.delete', 'users.export',
        'roles.view', 'roles.assign', 'roles.manage',
        'organizations.view', 'organizations.create', 'organizations.verify', 'organizations.suspend', 'organizations.members',
        'numbers.view', 'numbers.review', 'numbers.status.change', 'numbers.alias.manage', 'numbers.export',
        'reports.view', 'reports.triage', 'reports.request_info', 'reports.reject', 'reports.verify', 'reports.merge', 'reports.export',
        'evidence.view', 'evidence.download', 'evidence.upload', 'evidence.quarantine', 'evidence.delete', 'evidence.export',
        'cases.view', 'cases.create', 'cases.assign', 'cases.note', 'cases.resolve', 'cases.close', 'cases.export', 'cases.archive',
        'disputes.view', 'disputes.investigate', 'disputes.decide',
        'intelligence.view', 'intelligence.review', 'intelligence.rules.manage', 'intelligence.export',
        'locations.view', 'locations.manage',
        'notifications.view', 'notifications.templates.manage',
        'partners.view', 'partners.clients.manage', 'partners.tokens.manage', 'partners.webhooks.manage', 'partners.requests.view',
        'content.view', 'content.create', 'content.update', 'content.publish', 'content.archive',
        'audit.view', 'audit.export',
        'settings.view', 'settings.update', 'settings.integrations.manage',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ($this->permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $roles = [
            'super_admin' => $this->permissions,
            'administrator' => [
                'users.view', 'users.create', 'users.update', 'users.suspend', 'users.export',
                'roles.view', 'roles.assign', 'roles.manage',
                'organizations.view', 'organizations.create', 'organizations.verify', 'organizations.suspend', 'organizations.members',
                'numbers.view', 'reports.view', 'cases.view', 'disputes.view', 'intelligence.view',
                'partners.view', 'partners.clients.manage', 'partners.tokens.manage', 'partners.webhooks.manage', 'partners.requests.view',
                'content.view', 'content.create', 'content.update', 'content.publish', 'content.archive',
                'audit.view', 'settings.view', 'settings.update',
            ],
            'partner_manager' => [
                'users.view', 'organizations.view', 'organizations.create', 'organizations.verify',
                'organizations.suspend', 'organizations.members', 'partners.view',
                'partners.clients.manage', 'partners.tokens.manage', 'partners.webhooks.manage', 'partners.requests.view',
            ],
            'moderator' => [
                'organizations.view', 'numbers.view', 'reports.view', 'reports.triage',
                'reports.request_info', 'reports.reject', 'reports.merge', 'evidence.view',
                'cases.view', 'disputes.view',
            ],
            'senior_moderator' => [
                'users.view', 'organizations.view',
                'numbers.view', 'numbers.review', 'numbers.status.change',
                'reports.view', 'reports.triage', 'reports.request_info', 'reports.reject', 'reports.verify', 'reports.merge', 'reports.export',
                'evidence.view', 'evidence.download',
                'cases.view', 'disputes.view', 'disputes.investigate', 'disputes.decide', 'intelligence.view',
            ],
            'investigator' => [
                'users.view', 'organizations.view', 'numbers.view', 'reports.view',
                'evidence.view', 'evidence.download',
                'cases.view', 'cases.create', 'cases.note', 'cases.resolve', 'cases.export',
                'disputes.view', 'intelligence.view',
            ],
            'lead_investigator' => [
                'users.view', 'organizations.view', 'numbers.view', 'reports.view',
                'evidence.view', 'evidence.download',
                'cases.view', 'cases.create', 'cases.assign', 'cases.note', 'cases.resolve', 'cases.close', 'cases.export', 'cases.archive',
                'disputes.view', 'disputes.investigate', 'intelligence.view',
            ],
            'analyst' => [
                'organizations.view', 'numbers.view', 'reports.view', 'cases.view',
                'intelligence.view', 'intelligence.review', 'intelligence.export',
            ],
            'evidence_officer' => [
                'numbers.view', 'reports.view',
                'evidence.view', 'evidence.download', 'evidence.upload', 'evidence.quarantine', 'evidence.delete', 'evidence.export',
                'cases.view', 'audit.view',
            ],
            'support_agent' => [
                'users.view', 'organizations.view', 'numbers.view', 'reports.view',
                'cases.view', 'disputes.view',
            ],
            'content_editor' => [
                'content.view', 'content.create', 'content.update', 'content.publish', 'content.archive',
            ],
            'auditor' => array_values(array_filter(
                $this->permissions,
                static fn (string $permission): bool => str_ends_with($permission, '.view') || str_ends_with($permission, '.export'),
            )),
        ];

        foreach ($roles as $name => $permissions) {
            $role = Role::findOrCreate($name, 'web');
            $role->syncPermissions($permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
