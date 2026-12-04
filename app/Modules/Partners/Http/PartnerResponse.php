<?php

declare(strict_types=1);

namespace App\Modules\Partners\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

final class PartnerResponse
{
    /**
     * @param  array<int, array<string, string>>  $details
     */
    public static function error(string $code, string $message, int $status, array $details = []): JsonResponse
    {
        $request = app()->bound('request') ? request() : null;
        $requestId = $request?->header('X-Request-ID') ?: (string) Str::ulid();

        $error = [
            'code' => $code,
            'message' => $message,
            'request_id' => $requestId,
        ];

        if ($details !== []) {
            $error['details'] = $details;
        }

        return response()->json(['error' => $error], $status);
    }
}
