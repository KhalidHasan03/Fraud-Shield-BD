<?php

declare(strict_types=1);

namespace App\Modules\Partners\Services;

use App\Modules\Audit\Models\AuditEvent;
use App\Modules\Partners\Models\PartnerClient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

final class PartnerAuditService
{
    /**
     * @param  array<string, mixed>  $after
     */
    public function record(PartnerClient $client, string $action, ?Model $target = null, array $after = []): AuditEvent
    {
        $request = app()->bound('request') ? request() : null;

        return AuditEvent::query()->create([
            'actor_type' => 'partner',
            'actor_id' => $client->getKey(),
            'action' => $action,
            'target_type' => $target !== null ? $target::class : null,
            'target_id' => $target?->getKey(),
            'after' => $after === [] ? null : $after,
            'ip_address' => $request?->ip(),
            'user_agent' => $request !== null ? Str::limit((string) $request->userAgent(), 255, '') : null,
            'correlation_id' => $request?->header('X-Request-ID') ?: (string) Str::ulid(),
        ]);
    }
}
