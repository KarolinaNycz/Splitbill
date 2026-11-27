<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final readonly class Bill
{
    public function __construct(
        private int $id,
        private int $userId,
        private string $name,
        private int $peopleCount,
        private string $totalAmount,
        private string $amountPerPerson,
        private DateTimeImmutable $createdAt,
        private Currency $currency = Currency::PLN,
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPeopleCount(): int
    {
        return $this->peopleCount;
    }

    public function getTotalAmount(): string
    {
        return $this->totalAmount;
    }

    public function getAmountPerPerson(): string
    {
        return $this->amountPerPerson;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getCurrency(): Currency
    {
        return $this->currency;
    }
}
