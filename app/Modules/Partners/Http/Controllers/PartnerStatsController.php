<?php

declare(strict_types=1);

namespace App\Modules\Partners\Http\Controllers;

use App\Modules\Partners\Services\PartnerStatsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PartnerStatsController extends PartnerApiController
{
    public function __invoke(Request $request, PartnerStatsService $stats): JsonResponse
    {
        $this->partner($request);

        return response()->json(['data' => $stats->summary()]);
    }
}
