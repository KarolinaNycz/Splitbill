<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final readonly class GroupExpense
{
    /** @param array<int, int> $shares Udział każdego uczestnika w najmniejszej jednostce waluty. */
    public function __construct(
        public int $id,
        public string $name,
        public int $payerId,
        public int $totalCents,
        public Currency $currency,
        public DateTimeImmutable $createdAt,
        public array $shares,
    ) {
    }

    /** @param non-empty-list<int> $participantIds
     *  @return array<int, int>
     */
    public static function splitEqually(int $totalCents, array $participantIds): array
    {
        sort($participantIds, SORT_NUMERIC);
        $count = count($participantIds);
        $baseShare = intdiv($totalCents, $count);
        $remainder = $totalCents % $count;
        $shares = [];
        foreach ($participantIds as $index => $userId) {
            $shares[$userId] = $baseShare + ($index < $remainder ? 1 : 0);
        }

        return $shares;
    }

    public function formatAmount(int $cents): string
    {
        return number_format(intdiv($cents, 100), 0, ',', ' ')
            . ',' . str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT)
            . ' ' . $this->currency->displayUnit();
    }
}
