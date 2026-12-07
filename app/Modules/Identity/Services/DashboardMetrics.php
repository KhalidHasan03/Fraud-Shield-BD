<?php

declare(strict_types=1);

namespace App\Modules\Identity\Services;

use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Identity\Models\User;
use App\Modules\Numbers\Models\NumberProfile;
use App\Modules\Privacy\Models\PrivacyRequest;
use App\Modules\Reporting\Models\Report;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

final class DashboardMetrics
{
    /**
     * @return array<string, mixed>
     */
    public function for(User $user): array
    {
        $reports = $this->reportMetrics($user);
        $cases = $this->caseMetrics($user);
        $notifications = $this->notificationMetrics($user);
        $privacy = $this->privacyMetrics($user);

        return [
            'generated_at' => now(),
            'reports' => $reports,
            'cases' => $cases,
            'notifications' => $notifications,
            'privacy' => $privacy,
            'security' => $this->securityMetrics($user),
            'signals' => $this->signalMetrics($user, $reports['total']),
            'watch_numbers' => $this->watchNumbers($user),
        ];
    }

    /**
     * @return array{total:int,open:int,verified:int,rejected:int,by_status:array<string,int>,recent:Collection<int, Report>}
     */
    private function reportMetrics(User $user): array
    {
        $base = Report::query()->where('reporter_id', $user->getKey());

        $byStatus = (clone $base)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status')
            ->map(fn ($value): int => (int) $value)
            ->all();

        $total = array_sum($byStatus);
        $open = ($byStatus[Report::STATUS_SUBMITTED] ?? 0)
            + ($byStatus[Report::STATUS_UNDER_REVIEW] ?? 0)
            + ($byStatus[Report::STATUS_NEEDS_INFO] ?? 0)
            + ($byStatus[Report::STATUS_AWAITING_CONTACT] ?? 0);
        $verified = $byStatus[Report::STATUS_VERIFIED] ?? 0;
        $rejected = $byStatus[Report::STATUS_REJECTED] ?? 0;

        $recent = (clone $base)
            ->latest('created_at')
            ->limit(5)
            ->get(['id', 'reference', 'status', 'normalized_number', 'title', 'created_at']);

        return [
            'total' => $total,
            'open' => $open,
            'verified' => $verified,
            'rejected' => $rejected,
            'by_status' => $byStatus,
            'recent' => $recent,
        ];
    }

    /**
     * @return array{total:int,active:int,by_status:array<string,int>,recent:Collection<int, CaseRecord>}
     */
    private function caseMetrics(User $user): array
    {
        $base = CaseRecord::query()->visibleTo($user);

        $byStatus = (clone $base)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status')
            ->map(fn ($value): int => (int) $value)
            ->all();

        $total = array_sum($byStatus);
        $active = $total - ($byStatus[CaseRecord::STATUS_CLOSED] ?? 0) - ($byStatus[CaseRecord::STATUS_ARCHIVED] ?? 0);

        $recent = (clone $base)
            ->latest('updated_at')
            ->limit(5)
            ->get(['id', 'reference', 'title', 'status', 'priority', 'updated_at']);

        return [
            'total' => $total,
            'active' => $active,
            'by_status' => $byStatus,
            'recent' => $recent,
        ];
    }

    /**
     * @return array{unread:int,recent:Collection<int, DatabaseNotification>}
     */
    private function notificationMetrics(User $user): array
    {
        $recent = $user->notifications()
            ->latest()
            ->limit(5)
            ->get(['id', 'type', 'data', 'read_at', 'created_at']);

        return [
            'unread' => (int) $user->unreadNotifications()->count(),
            'recent' => $recent,
        ];
    }

    /**
     * @return array{latest_status:string|null,open:int}
     */
    private function privacyMetrics(User $user): array
    {
        if (! Schema::hasTable('privacy_requests')) {
            return ['latest_status' => null, 'open' => 0];
        }

        $base = PrivacyRequest::query()->where('user_id', $user->getKey());

        $latest = (clone $base)->latest('created_at')->first(['status']);
        $open = (clone $base)->open()->count();

        return [
            'latest_status' => $latest?->status,
            'open' => $open,
        ];
    }

    /**
     * @return array{email_verified:bool,two_factor:bool,account_status:string,last_login_at:mixed,locale:string,timezone:string}
     */
    private function securityMetrics(User $user): array
    {
        return [
            'email_verified' => $user->hasVerifiedEmail(),
            'two_factor' => $user->hasEnabledTwoFactor(),
            'account_status' => $user->status,
            'last_login_at' => $user->last_login_at,
            'locale' => $user->preferredLocale(),
            'timezone' => $user->timezone,
        ];
    }

    /**
     * @return array{watched_numbers:int,flagged_numbers:int}
     */
    private function signalMetrics(User $user, int $reportTotal): array
    {
        if ($reportTotal === 0 || ! Schema::hasTable('numbers')) {
            return ['watched_numbers' => 0, 'flagged_numbers' => 0];
        }

        $numbers = NumberProfile::query()
            ->whereIn('id', Report::query()
                ->where('reporter_id', $user->getKey())
                ->whereNotNull('number_profile_id')
                ->select('number_profile_id'));

        $watched = (clone $numbers)->count();
        $flagged = (clone $numbers)
            ->whereIn('status', [NumberProfile::STATUS_REPORTED, NumberProfile::STATUS_UNDER_REVIEW, NumberProfile::STATUS_VERIFIED])
            ->count();

        return [
            'watched_numbers' => $watched,
            'flagged_numbers' => $flagged,
        ];
    }

    /**
     * @return Collection<int, NumberProfile>
     */
    private function watchNumbers(User $user): Collection
    {
        if (! Schema::hasTable('numbers')) {
            return collect();
        }

        return NumberProfile::query()
            ->whereIn('id', Report::query()
                ->where('reporter_id', $user->getKey())
                ->whereNotNull('number_profile_id')
                ->select('number_profile_id'))
            ->latest('last_reported_at')
            ->limit(5)
            ->get(['id', 'masked', 'type', 'status', 'report_count', 'last_reported_at']);
    }
}
