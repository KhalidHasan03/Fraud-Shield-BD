<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Modules\Partners\Models\PartnerClient;
use App\Modules\Partners\Models\PartnerRequest;
use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

final class AuditPartnerRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        $requestId = $this->requestId($request);
        $request->headers->set('X-Request-ID', $requestId);

        try {
            $response = $next($request);
        } catch (Throwable $exception) {
            $statusCode = match (true) {
                $exception instanceof AuthenticationException => 401,
                $exception instanceof HttpExceptionInterface => $exception->getStatusCode(),
                default => 500,
            };

            $this->record($request, $requestId, $statusCode);

            throw $exception;
        }

        $response->headers->set('X-Request-ID', $requestId);
        $this->record($request, $requestId, $response->getStatusCode());

        return $response;
    }

    private function record(Request $request, string $requestId, int $statusCode): void
    {
        $client = $request->user();

        if ($client instanceof PartnerClient) {
            $client->forceFill(['last_used_at' => now()])->saveQuietly();
        }

        PartnerRequest::query()->create([
            'partner_client_id' => $client instanceof PartnerClient ? $client->getKey() : null,
            'method' => $request->method(),
            'path' => '/'.ltrim($request->path(), '/'),
            'status_code' => $statusCode,
            'request_id' => $requestId,
            'ip_address' => $request->ip(),
            'idempotency_key' => $this->idempotencyKey($request),
            'created_at' => now(),
        ]);
    }

    private function requestId(Request $request): string
    {
        $requestId = trim((string) $request->header('X-Request-ID', ''));

        return $requestId !== '' ? mb_substr($requestId, 0, 64) : (string) Str::ulid();
    }

    private function idempotencyKey(Request $request): ?string
    {
        $key = trim((string) $request->header('Idempotency-Key', ''));

        return $key !== '' ? mb_substr($key, 0, 120) : null;
    }
}
