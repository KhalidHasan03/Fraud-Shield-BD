<?php

declare(strict_types=1);

namespace App\Modules\Partners\Services;

use App\Modules\Partners\Http\PartnerResponse;
use App\Modules\Partners\Models\PartnerClient;
use App\Modules\Partners\Models\PartnerOperation;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PartnerIdempotencyService
{
    /**
     * @param  Closure(): JsonResponse  $callback
     */
    public function run(
        PartnerClient $client,
        string $endpoint,
        Request $request,
        Closure $callback,
    ): JsonResponse {
        $key = trim((string) $request->header('Idempotency-Key', ''));

        if ($key === '') {
            return PartnerResponse::error(
                'validation_failed',
                'The Idempotency-Key header is required.',
                422,
                [['field' => 'Idempotency-Key', 'issue' => 'required']],
            );
        }

        $requestHash = hash('sha256', $this->canonical($request->all()));
        $cutoff = now()->subHours(max(1, (int) config('partners.idempotency_ttl_hours', 24)));

        $existing = PartnerOperation::query()
            ->where('partner_client_id', $client->getKey())
            ->where('endpoint', $endpoint)
            ->where('idempotency_key', $key)
            ->where('created_at', '>=', $cutoff)
            ->first();

        if ($existing !== null) {
            if (! hash_equals($existing->request_hash, $requestHash)) {
                return PartnerResponse::error(
                    'conflict',
                    'This idempotency key was already used with a different payload.',
                    409,
                );
            }

            return response()->json($existing->response_body, $existing->status_code);
        }

        PartnerOperation::query()
            ->where('partner_client_id', $client->getKey())
            ->where('endpoint', $endpoint)
            ->where('idempotency_key', $key)
            ->where('created_at', '<', $cutoff)
            ->delete();

        $response = $callback();

        if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
            PartnerOperation::query()->create([
                'partner_client_id' => $client->getKey(),
                'endpoint' => $endpoint,
                'idempotency_key' => $key,
                'request_hash' => $requestHash,
                'response_body' => $response->getData(true),
                'status_code' => $response->getStatusCode(),
            ]);
        }

        return $response;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function canonical(array $data): string
    {
        return json_encode($this->sortRecursive($data), JSON_THROW_ON_ERROR);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function sortRecursive(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->sortRecursive($value);
            }
        }

        ksort($data);

        return $data;
    }
}
