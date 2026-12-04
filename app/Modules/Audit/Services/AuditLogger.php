<?php

declare(strict_types=1);

namespace App\Modules\Audit\Services;

use App\Modules\Audit\Models\AuditEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AuditLogger
{
    /**
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     */
    public function record(
        string $action,
        ?Model $target = null,
        array $before = [],
        array $after = [],
        ?string $reason = null,
    ): AuditEvent {
        $user = auth()->user();
        $request = app()->bound('request') ? request() : null;

        return AuditEvent::create([
            'actor_type' => $user !== null ? 'user' : 'system',
            'actor_id' => $user?->getAuthIdentifier(),
            'action' => $action,
            'target_type' => $target !== null ? $target::class : null,
            'target_id' => $target?->getKey(),
            'before' => $before === [] ? null : $this->redact($before),
            'after' => $after === [] ? null : $this->redact($after),
            'reason' => $reason,
            'ip_address' => $request?->ip(),
            'user_agent' => $request !== null ? Str::limit((string) $request->userAgent(), 255, '') : null,
            'correlation_id' => $request?->header('X-Request-ID') ?: (string) Str::ulid(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function redact(array $data): array
    {
        $blocked = [
            'password',
            'password_confirmation',
            'remember_token',
            'token',
            'access_token',
            'two_factor_secret',
            'two_factor_recovery_codes',
        ];

        foreach ($data as $key => $value) {
            if (in_array((string) $key, $blocked, true)) {
                $data[$key] = '[redacted]';

                continue;
            }

            if (is_array($value)) {
                $data[$key] = $this->redact($value);
            }
        }

        return $data;
    }
}
