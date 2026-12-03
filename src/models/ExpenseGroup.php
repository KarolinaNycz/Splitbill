<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final readonly class ExpenseGroup
{
    public function __construct(
        private int $id,
        private int $ownerId,
        private string $name,
        private ?string $description,
        private DateTimeImmutable $createdAt,
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isOwnedBy(int $userId): bool
    {
        return $this->ownerId === $userId;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}
