<?php

declare(strict_types=1);

namespace App\Modules\Partners\Filament\Resources\IntegrationAuthorizations\Pages;

use App\Modules\Partners\Filament\Resources\IntegrationAuthorizations\IntegrationAuthorizationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateIntegrationAuthorization extends CreateRecord
{
    protected static string $resource = IntegrationAuthorizationResource::class;
}
