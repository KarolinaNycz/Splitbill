<?php

declare(strict_types=1);

namespace App\Model;

final readonly class User
{
    public function __construct(
        private int $id,
        private string $email,
        private string $passwordHash,
        private ?string $displayName = null,
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDisplayName(): string
    {
        return $this->displayName ?? $this->email;
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }
}
