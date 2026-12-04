<?php

declare(strict_types=1);

namespace App\Modules\Partners\Filament\Resources\PartnerRequests\Pages;

use App\Modules\Partners\Filament\Resources\PartnerRequests\PartnerRequestResource;
use Filament\Resources\Pages\ListRecords;

class ListPartnerRequests extends ListRecords
{
    protected static string $resource = PartnerRequestResource::class;
}
