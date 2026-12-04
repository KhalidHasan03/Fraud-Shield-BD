<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Identity\Models\User;
use App\Modules\Privacy\Exceptions\LegalHoldException;
use App\Modules\Privacy\Models\PrivacyRequest;
use App\Modules\Privacy\Services\PrivacyRequestService;
use App\Modules\Privacy\Services\UserAnonymizer;
use Illuminate\Console\Command;

class AnonymizeDueUsersCommand extends Command
{
    protected $signature = 'privacy:anonymize-due';

    protected $description = 'Anonymize deactivated users whose deletion cooling period has elapsed';

    public function __construct(
        private readonly UserAnonymizer $anonymizer,
        private readonly PrivacyRequestService $privacyRequests,
        private readonly AuditLogger $audit,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $days = (int) config('security.privacy.anonymize_after_days', 30);
        $cutoff = now()->subDays($days);
        $processed = 0;
        $skipped = 0;
        $completedRequests = 0;

        User::query()
            ->where('status', User::STATUS_DEACTIVATED)
            ->whereNull('anonymized_at')
            ->where('updated_at', '<=', $cutoff)
            ->orderBy('id')
            ->chunkById(100, function ($users) use (&$processed, &$skipped, &$completedRequests): void {
                foreach ($users as $user) {
                    if (! $user instanceof User) {
                        continue;
                    }

                    if ($user->legal_hold) {
                        $skipped++;

                        continue;
                    }

                    try {
                        $this->anonymizer->anonymize($user);
                        $processed++;
                    } catch (LegalHoldException) {
                        $skipped++;

                        continue;
                    }

                    PrivacyRequest::query()
                        ->where('user_id', $user->getKey())
                        ->where('type', PrivacyRequest::TYPE_DELETION)
                        ->open()
                        ->orderBy('id')
                        ->each(function (PrivacyRequest $request) use (&$completedRequests): void {
                            $this->privacyRequests->complete(
                                $request,
                                actor: null,
                                notes: 'Completed automatically after the retention cooling period.',
                            );
                            $completedRequests++;
                        });
                }
            });

        $this->audit->record('privacy.anonymization_job_ran', null, [], [
            'processed_users' => $processed,
            'skipped_users' => $skipped,
            'completed_requests' => $completedRequests,
            'cutoff' => $cutoff->toIso8601String(),
        ]);

        $this->info("Processed {$processed} users, skipped {$skipped}, completed {$completedRequests} deletion requests.");

        return self::SUCCESS;
    }
}
