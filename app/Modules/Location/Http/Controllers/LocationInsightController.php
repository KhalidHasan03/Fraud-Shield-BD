<?php

declare(strict_types=1);

namespace App\Modules\Location\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Location\Services\LocationAggregateService;
use Illuminate\Contracts\View\View;

final class LocationInsightController extends Controller
{
    public function __invoke(LocationAggregateService $aggregate): View
    {
        abort_unless((bool) config('location.enabled', false), 404);

        return view('location::insights', [
            'groups' => $aggregate->reportCountsByDivision(),
            'minimum' => $aggregate->minimumGroupSize(),
        ]);
    }
}
