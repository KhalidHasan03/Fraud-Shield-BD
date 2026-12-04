<?php

declare(strict_types=1);

namespace App\Modules\Reporting\Services;

use App\Modules\Identity\Models\User;
use App\Modules\Reporting\Models\ReportDraft;
use Illuminate\Support\Str;

final readonly class ReportDraftService
{
    public function start(?User $user): ReportDraft
    {
        return ReportDraft::query()->create([
            'token' => Str::random(64),
            'idempotency_key' => (string) Str::ulid(),
            'user_id' => $user?->getKey(),
            'data' => ['step' => 1],
            'expires_at' => now()->addDays(2),
        ]);
    }

    public function find(string $token): ?ReportDraft
    {
        $draft = ReportDraft::query()->where('token', $token)->first();

        if ($draft === null || $draft->isExpired()) {
            return null;
        }

        $userId = auth()->id();

        if ($draft->user_id !== null && $draft->user_id !== $userId) {
            return null;
        }

        return $draft;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(ReportDraft $draft, array $data): ReportDraft
    {
        $draft->update([
            'data' => array_replace($draft->data ?? [], $data),
        ]);

        return $draft->refresh();
    }

    public function discard(ReportDraft $draft): void
    {
        $draft->delete();
    }
}
