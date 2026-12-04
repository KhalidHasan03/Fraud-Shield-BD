<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Supported Locales
    |--------------------------------------------------------------------------
    |
    | FraudShield BD is Bangla-first. English remains available for partners,
    | investigators, and international contributors.
    |
    */

    'locales' => [
        'bn' => 'বাংলা',
        'en' => 'English',
    ],

    'default' => env('APP_LOCALE', 'bn'),
];
