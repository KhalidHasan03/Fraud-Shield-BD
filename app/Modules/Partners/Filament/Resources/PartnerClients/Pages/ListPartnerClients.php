<?php

declare(strict_types=1);

namespace App\Modules\Partners\Filament\Resources\PartnerClients\Pages;

use App\Modules\Partners\Filament\Resources\PartnerClients\PartnerClientResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPartnerClients extends ListRecords
{
    protected static string $resource = PartnerClientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
