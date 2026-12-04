<?php

declare(strict_types=1);

namespace App\Modules\Organizations\Filament\Resources\Organizations\Pages;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Organizations\Filament\Resources\Organizations\OrganizationResource;
use App\Modules\Organizations\Models\Organization;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use LogicException;

class EditOrganization extends EditRecord
{
    protected static string $resource = OrganizationResource::class;

    /**
     * @var array<string, mixed>
     */
    private array $before = [];

    protected function beforeSave(): void
    {
        $organization = $this->organizationRecord();

        $this->before = [
            'name' => $organization->name,
            'type' => $organization->type,
            'status' => $organization->status,
            'website' => $organization->website,
            'contact_email' => $organization->contact_email,
        ];
    }

    protected function afterSave(): void
    {
        $organization = $this->organizationRecord()->refresh();

        app(AuditLogger::class)->record('organization.updated', $organization, $this->before, [
            'name' => $organization->name,
            'type' => $organization->type,
            'status' => $organization->status,
            'website' => $organization->website,
            'contact_email' => $organization->contact_email,
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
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
