<?php

declare(strict_types=1);

namespace App\Modules\Organizations\Filament\Resources\Organizations\Pages;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Organizations\Filament\Resources\Organizations\OrganizationResource;
use App\Modules\Organizations\Models\Organization;
use Filament\Resources\Pages\CreateRecord;
use LogicException;

class CreateOrganization extends CreateRecord
{
    protected static string $resource = OrganizationResource::class;

    protected function afterCreate(): void
    {
        $organization = $this->organizationRecord();

        app(AuditLogger::class)->record('organization.created', $organization, [], [
            'name' => $organization->name,
            'type' => $organization->type,
            'status' => $organization->status,
        ]);
    }

    private function organizationRecord(): Organization
    {
        $record = $this->getRecord();

        if (! $record instanceof Organization) {
            throw new LogicException('Expected an organization record.');
        }

        return $record;
    }
}
