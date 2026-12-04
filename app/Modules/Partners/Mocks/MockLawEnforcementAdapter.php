<?php

declare(strict_types=1);

namespace App\Modules\Partners\Mocks;

use App\Modules\Partners\Models\IntegrationAuthorization;

final class MockLawEnforcementAdapter extends MockAdapter
{
    public function provider(): string
    {
        return IntegrationAuthorization::PROVIDER_LAW_ENFORCEMENT;
    }

    protected function status(): string
    {
        return 'mock_manual_review_required';
    }
}
