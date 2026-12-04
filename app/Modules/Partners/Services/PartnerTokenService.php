<?php

declare(strict_types=1);

namespace App\Modules\Partners\Services;

use App\Modules\Partners\Models\PartnerClient;
use Illuminate\Support\Facades\DB;

final readonly class PartnerTokenService
{
    public function __construct(private PartnerAuditService $audit) {}

    public function issue(PartnerClient $client): string
    {
        return $this->create($client, 'partner.token_issued');
    }

    public function rotate(PartnerClient $client): string
    {
        return $this->create($client, 'partner.token_rotated');
    }

    public function revoke(PartnerClient $client): void
    {
        DB::transaction(function () use ($client): void {
            $client->tokens()->delete();

            $client->forceFill([
                'token_hash' => null,
                'status' => PartnerClient::STATUS_REVOKED,
            ])->save();

            $this->audit->record($client, 'partner.token_revoked', $client);
        });
    }

    private function create(PartnerClient $client, string $action): string
    {
        return DB::transaction(function () use ($client, $action): string {
            $client->tokens()->delete();

            $plainTextToken = $client->createToken(
                'partner:'.$client->public_id,
                $client->scopes,
                $client->expires_at,
            )->plainTextToken;

            $client->forceFill([
                'token_hash' => hash('sha256', $plainTextToken),
                'status' => PartnerClient::STATUS_ACTIVE,
                'last_used_at' => null,
            ])->save();

            $this->audit->record($client, $action, $client, [
                'scopes' => $client->scopes,
                'expires_at' => $client->expires_at?->toIso8601String(),
            ]);

            return $plainTextToken;
        });
    }
}
