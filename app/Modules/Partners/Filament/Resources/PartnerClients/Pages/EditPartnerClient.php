<?php

declare(strict_types=1);

namespace App\Modules\Partners\Filament\Resources\PartnerClients\Pages;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Partners\Filament\Resources\PartnerClients\PartnerClientResource;
use App\Modules\Partners\Models\PartnerClient;
use Filament\Resources\Pages\EditRecord;
use LogicException;

class EditPartnerClient extends EditRecord
{
    protected static string $resource = PartnerClientResource::class;

    /**
     * @var array<string, mixed>
     */
    private array $before = [];

    protected function beforeSave(): void
    {
        $client = $this->clientRecord();

        $this->before = [
            'name' => $client->name,
            'organization_id' => $client->organization_id,
            'scopes' => $client->scopes,
            'status' => $client->status,
            'webhook_url' => $client->webhook_url,
            'rate_limit_per_minute' => $client->rate_limit_per_minute,
        ];
    }

    protected function afterSave(): void
    {
        $client = $this->clientRecord()->refresh();

        app(AuditLogger::class)->record('partner.client_updated', $client, $this->before, [
            'name' => $client->name,
            'organization_id' => $client->organization_id,
            'scopes' => $client->scopes,
            'status' => $client->status,
            'webhook_url' => $client->webhook_url,
            'rate_limit_per_minute' => $client->rate_limit_per_minute,
        ]);
    }

    private function clientRecord(): PartnerClient
    {
        $record = $this->getRecord();

        if (! $record instanceof PartnerClient) {
            throw new LogicException('Expected a partner client record.');
        }

        return $record;
    }
}
