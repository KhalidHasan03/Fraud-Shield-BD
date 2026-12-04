<?php

declare(strict_types=1);

namespace App\Modules\Privacy\Services;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Identity\Models\User;
use App\Modules\Privacy\Models\PrivacyRequest;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

final class PrivacyRequestService
{
    public function __construct(
        private readonly UserAnonymizer $anonymizer,
        private readonly AuditLogger $audit,
    ) {}

    public function submit(User $user, string $type, string $details): PrivacyRequest
    {
        if (! in_array($type, [PrivacyRequest::TYPE_CORRECTION, PrivacyRequest::TYPE_DELETION], true)) {
            throw new InvalidArgumentException("Unsupported privacy request type [{$type}].");
        }

        $request = PrivacyRequest::create([
            'user_id' => $user->getKey(),
            'email' => $user->email,
            'type' => $type,
            'status' => PrivacyRequest::STATUS_PENDING,
            'details' => $details,
            'due_at' => now()->addDays((int) config('security.privacy.request_sla_days', 30)),
        ]);

        $this->audit->record('privacy.request_created', $request, [], [
            'type' => $request->type,
            'status' => $request->status,
        ]);

        return $request;
    }

    public function recordExport(User $user): PrivacyRequest
    {
        $request = PrivacyRequest::create([
            'user_id' => $user->getKey(),
            'email' => $user->email,
            'type' => PrivacyRequest::TYPE_EXPORT,
            'status' => PrivacyRequest::STATUS_COMPLETED,
            'completed_at' => now(),
        ]);

        $this->audit->record('privacy.exported', $user, [], [
            'request' => $request->public_id,
        ]);

        return $request;
    }

    public function complete(PrivacyRequest $request, ?User $actor, ?string $notes = null): PrivacyRequest
    {
        if (! $request->isOpen()) {
            throw new RuntimeException('This privacy request is already closed.');
        }

        DB::transaction(function () use ($request, $actor, $notes): void {
            if ($request->type === PrivacyRequest::TYPE_DELETION) {
                $target = $request->user;

                if (! $target instanceof User) {
                    throw new RuntimeException('The account linked to this request no longer exists.');
                }

                if ($target->anonymized_at === null) {
                    $this->anonymizer->anonymize($target);
                }
            }

            $request->forceFill([
                'status' => PrivacyRequest::STATUS_COMPLETED,
                'response_notes' => $notes,
                'handled_by' => $actor?->getKey(),
                'completed_at' => now(),
            ])->save();
        });

        $this->audit->record('privacy.request_completed', $request, [], [
            'type' => $request->type,
            'status' => $request->status,
        ]);

        return $request->refresh();
    }

    public function reject(PrivacyRequest $request, User $actor, ?string $notes = null): PrivacyRequest
    {
        if (! $request->isOpen()) {
            throw new RuntimeException('This privacy request is already closed.');
        }

        $request->forceFill([
            'status' => PrivacyRequest::STATUS_REJECTED,
            'response_notes' => $notes,
            'handled_by' => $actor->getKey(),
            'completed_at' => now(),
        ])->save();

        $this->audit->record('privacy.request_rejected', $request, [], [
            'type' => $request->type,
            'status' => $request->status,
        ]);

        return $request->refresh();
    }
}
