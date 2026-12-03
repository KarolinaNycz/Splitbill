<?php

declare(strict_types=1);

namespace App;

final class Csrf
{
    public static function token(): string
    {
        return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
    }

    public static function isValid(mixed $submittedToken): bool
    {
        $sessionToken = $_SESSION['csrf_token'] ?? null;

        return is_string($sessionToken)
            && is_string($submittedToken)
            && hash_equals($sessionToken, $submittedToken);
    }
}
