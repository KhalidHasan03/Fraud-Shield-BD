<?php

declare(strict_types=1);

namespace App\Modules\Partners\Filament\Resources\IntegrationAuthorizations\Pages;

use App\Modules\Partners\Filament\Resources\IntegrationAuthorizations\IntegrationAuthorizationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListIntegrationAuthorizations extends ListRecords
{
    protected static string $resource = IntegrationAuthorizationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
