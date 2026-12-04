<?php

declare(strict_types=1);

namespace App\Modules\Numbers\Services;

use App\Modules\Numbers\Models\NumberProfile;
use App\Modules\Numbers\Support\NumberLookupResult;
use App\Modules\Numbers\Support\PhoneNumberNormalizer;

final readonly class NumberLookupService
{
    public function __construct(private PhoneNumberNormalizer $normalizer) {}

    public function lookup(string $input, bool $forStaff = false): ?NumberLookupResult
    {
        $normalized = $this->normalizer->normalize($input);

        if ($normalized === null) {
            return null;
        }

        $masked = $this->normalizer->mask($normalized);
        $number = NumberProfile::query()->where('normalized', $normalized)->first();

        if ($number === null) {
            return new NumberLookupResult(
                masked: $masked,
                type: NumberProfile::TYPE_MOBILE,
                status: NumberProfile::STATUS_NO_REPORTS,
                band: 'none',
                lastReportedAt: null,
                message: __('numbers.messages.no_reports'),
            );
        }

        return new NumberLookupResult(
            masked: $number->masked,
            type: $number->type,
            status: $number->status,
            band: $this->band($number),
            lastReportedAt: $number->last_reported_at,
            message: __('numbers.messages.'.$number->status),
            reportCount: $forStaff ? $number->report_count : null,
        );
    }

    private function band(NumberProfile $number): string
    {
        if ($number->status === NumberProfile::STATUS_VERIFIED) {
            return 'high';
        }

        if ($number->status === NumberProfile::STATUS_DISPUTED) {
            return 'low';
        }

        if ($number->status === NumberProfile::STATUS_UNDER_REVIEW) {
            return 'moderate';
        }

        if ($number->status === NumberProfile::STATUS_REPORTED) {
            return $number->report_count >= 3 ? 'high' : 'moderate';
        }

        return 'none';
    }
}
