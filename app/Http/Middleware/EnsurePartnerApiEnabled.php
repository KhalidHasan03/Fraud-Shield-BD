<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Modules\Partners\Http\PartnerResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsurePartnerApiEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! (bool) config('partners.enabled', false)) {
            return PartnerResponse::error('not_found', 'Not found.', 404);
        }

        return $next($request);
    }
}
