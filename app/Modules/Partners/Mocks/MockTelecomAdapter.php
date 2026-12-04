<?php

declare(strict_types=1);

namespace App\Modules\Partners\Mocks;

use App\Modules\Partners\Models\IntegrationAuthorization;

final class MockTelecomAdapter extends MockAdapter
{
    public function provider(): string
    {
        return IntegrationAuthorization::PROVIDER_TELECOM;
    }

    protected function status(): string
    {
        return 'mock_subscriber_active';
    }
}
