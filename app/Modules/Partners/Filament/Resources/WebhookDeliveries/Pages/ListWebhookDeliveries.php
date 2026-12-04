<?php

declare(strict_types=1);

namespace App\Modules\Partners\Filament\Resources\WebhookDeliveries\Pages;

use App\Modules\Partners\Filament\Resources\WebhookDeliveries\WebhookDeliveryResource;
use Filament\Resources\Pages\ListRecords;

class ListWebhookDeliveries extends ListRecords
{
    protected static string $resource = WebhookDeliveryResource::class;
}
