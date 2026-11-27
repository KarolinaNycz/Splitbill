<?php

declare(strict_types=1);

namespace App\Repository;

use App\Database;
use App\Model\Bill;
use App\Model\Currency;
use DateTimeImmutable;
use PDO;

final class BillRepository
{
    public function save(
        int $userId,
        string $name,
        int $peopleCount,
        string $totalAmount,
        Currency $currency = Currency::PLN,
    ): void {
        $statement = Database::connection()->prepare(
            'INSERT INTO bills (user_id, name, people_count, total_amount, currency)
             VALUES (:user_id, :name, :people_count, :total_amount, :currency)',
        );
        $statement->execute([
            'user_id' => $userId,
            'name' => $name,
            'people_count' => $peopleCount,
            'total_amount' => $totalAmount,
            'currency' => $currency->value,
        ]);
    }

    /** @return list<Bill> */
    public function findByUser(int $userId): array
    {
        $statement = Database::connection()->prepare(
            'SELECT id, user_id, name, people_count, total_amount, currency,
                    ROUND(total_amount / people_count, 2) AS amount_per_person, created_at
             FROM bills WHERE user_id = :user_id
             ORDER BY created_at DESC, id DESC',
        );
        $statement->execute(['user_id' => $userId]);

        return array_map(
            static fn (array $row): Bill => new Bill(
                id: (int) $row['id'],
                userId: (int) $row['user_id'],
                name: (string) $row['name'],
                peopleCount: (int) $row['people_count'],
                totalAmount: (string) $row['total_amount'],
                amountPerPerson: (string) $row['amount_per_person'],
                createdAt: new DateTimeImmutable($row['created_at']),
                currency: Currency::from($row['currency']),
            ),
            $statement->fetchAll(PDO::FETCH_ASSOC),
        );
    }
}
