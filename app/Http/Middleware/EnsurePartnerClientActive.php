<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Modules\Partners\Http\PartnerResponse;
use App\Modules\Partners\Models\PartnerClient;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsurePartnerClientActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $client = $request->user();

        if (! $client instanceof PartnerClient) {
            return PartnerResponse::error('unauthenticated', 'A valid partner token is required.', 401);
        }

        if (! $client->isActive()) {
            return PartnerResponse::error('forbidden', 'This partner client is not active.', 403);
        }

        if ($client->ip_allowlist !== null
            && ! in_array((string) $request->ip(), $client->ip_allowlist, true)) {
            return PartnerResponse::error('forbidden', 'This IP address is not allowed.', 403);
        }

        return $next($request);
    }
}
