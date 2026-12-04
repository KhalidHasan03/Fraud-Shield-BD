<?php

declare(strict_types=1);

namespace App\Modules\Partners\Mocks;

use App\Modules\Partners\Models\IntegrationAuthorization;

final class MockBankAdapter extends MockAdapter
{
    public function provider(): string
    {
        return IntegrationAuthorization::PROVIDER_BANK;
    }

    protected function status(): string
    {
        return 'mock_no_hold_required';
    }
}
