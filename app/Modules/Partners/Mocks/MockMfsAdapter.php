<?php

declare(strict_types=1);

namespace App\Modules\Partners\Mocks;

use App\Modules\Partners\Models\IntegrationAuthorization;

final class MockMfsAdapter extends MockAdapter
{
    public function provider(): string
    {
        return IntegrationAuthorization::PROVIDER_MFS;
    }

    protected function status(): string
    {
        return 'mock_account_status_unavailable';
    }
}
