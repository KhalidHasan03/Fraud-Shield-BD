<?php

declare(strict_types=1);

use App\Modules\Numbers\Support\PhoneNumberNormalizer;

it('normalizes common bangladesh mobile formats', function (string $input, string $expected): void {
    expect((new PhoneNumberNormalizer)->normalize($input))->toBe($expected);
})->with([
    ['01712345678', '01712345678'],
    ['+8801712345678', '01712345678'],
    ['8801712345678', '01712345678'],
    ['01712-345678', '01712345678'],
    ['০১৭১২৩৪৫৬৭৮', '01712345678'],
    ['1712345678', '01712345678'],
]);

it('rejects invalid bangladesh mobile numbers', function (string $input): void {
    expect((new PhoneNumberNormalizer)->normalize($input))->toBeNull();
})->with([
    'short' => '0171234',
    'wrong prefix' => '01212345678',
    'landline' => '029999999',
    'letters' => 'not-a-number',
    'empty' => '',
]);

it('masks numbers without exposing all digits', function (): void {
    $normalizer = new PhoneNumberNormalizer;

    expect($normalizer->mask('01712345678'))->toBe('017****5678')
        ->and($normalizer->operator('01712345678'))->toBe('Grameenphone')
        ->and($normalizer->operator('01912345678'))->toBe('Banglalink')
        ->and($normalizer->operator('01512345678'))->toBe('Teletalk');
});
