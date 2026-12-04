<?php

declare(strict_types=1);

namespace App\Modules\Privacy\Exceptions;

use RuntimeException;

final class LegalHoldException extends RuntimeException
{
    public static function forUser(int $userId): self
    {
        return new self("User [{$userId}] is under legal hold and cannot be anonymized.");
    }
}
