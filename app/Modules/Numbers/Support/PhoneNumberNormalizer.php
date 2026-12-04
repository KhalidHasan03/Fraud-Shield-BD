<?php

declare(strict_types=1);

namespace App\Modules\Numbers\Support;

final class PhoneNumberNormalizer
{
    /**
     * @var array<string, string>
     */
    private const BANGLA_DIGITS = [
        '০' => '0', '১' => '1', '২' => '2', '৩' => '3', '৪' => '4',
        '৫' => '5', '৬' => '6', '৭' => '7', '৮' => '8', '৯' => '9',
    ];

    /**
     * @var array<string, string>
     */
    private const OPERATORS = [
        '013' => 'Grameenphone',
        '017' => 'Grameenphone',
        '014' => 'Banglalink',
        '019' => 'Banglalink',
        '015' => 'Teletalk',
        '016' => 'Robi',
        '018' => 'Robi',
    ];

    public function normalize(?string $input): ?string
    {
        if ($input === null) {
            return null;
        }

        $value = strtr(trim($input), self::BANGLA_DIGITS);
        $value = preg_replace('/[^\d+]/', '', $value) ?? '';

        if (str_starts_with($value, '+880')) {
            $value = '0'.substr($value, 4);
        } elseif (str_starts_with($value, '880')) {
            $value = '0'.substr($value, 3);
        } elseif (preg_match('/^1[3-9]\d{8}$/', $value) === 1) {
            $value = '0'.$value;
        }

        return preg_match('/^01[3-9]\d{8}$/', $value) === 1 ? $value : null;
    }

    public function mask(string $normalized): string
    {
        return substr($normalized, 0, 3).'****'.substr($normalized, -4);
    }

    public function operator(string $normalized): ?string
    {
        return self::OPERATORS[substr($normalized, 0, 3)] ?? null;
    }
}
