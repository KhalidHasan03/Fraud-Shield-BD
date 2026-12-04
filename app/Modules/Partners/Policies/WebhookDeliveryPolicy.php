<?php

declare(strict_types=1);

namespace App\Modules\Partners\Policies;

use App\Modules\Identity\Models\User;
use App\Modules\Partners\Models\WebhookDelivery;

class WebhookDeliveryPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('partners.webhooks.manage');
    }

    public function view(User $actor, WebhookDelivery $delivery): bool
    {
        return $actor->can('partners.webhooks.manage');
    }

    public function create(User $actor): bool
    {
        return false;
    }

    public function update(User $actor, WebhookDelivery $delivery): bool
    {
        return false;
    }

    public function delete(User $actor, WebhookDelivery $delivery): bool
    {
        return false;
    }
}
