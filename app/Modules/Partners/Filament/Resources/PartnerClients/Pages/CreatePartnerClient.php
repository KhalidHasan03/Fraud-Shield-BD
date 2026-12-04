<?php

declare(strict_types=1);

namespace App\Modules\Partners\Filament\Resources\PartnerClients\Pages;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Partners\Filament\Resources\PartnerClients\PartnerClientResource;
use App\Modules\Partners\Models\PartnerClient;
use Filament\Resources\Pages\CreateRecord;
use LogicException;

class CreatePartnerClient extends CreateRecord
{
    protected static string $resource = PartnerClientResource::class;

    protected function afterCreate(): void
    {
        $client = $this->getRecord();

        if (! $client instanceof PartnerClient) {
            throw new LogicException('Expected a partner client record.');
        }

        app(AuditLogger::class)->record('partner.client_created', $client, [], [
            'name' => $client->name,
            'organization_id' => $client->organization_id,
            'scopes' => $client->scopes,
        ]);
    }
}
