<?php

declare(strict_types=1);

namespace App\Repository;

use App\Database;
use App\Model\Currency;
use App\Model\GroupExpense;
use DateTimeImmutable;
use PDO;
use Throwable;

final class GroupExpenseRepository
{
    /** @return list<GroupExpense> */
    public function findByGroup(int $groupId): array
    {
        $statement = Database::connection()->prepare(
            'SELECT e.id, e.name, e.payer_id, e.total_cents, e.currency, e.created_at,
                    json_object_agg(s.user_id, s.amount_cents) AS shares
             FROM group_expenses e
             JOIN group_expense_shares s ON s.expense_id = e.id
             WHERE e.group_id = :group_id
             GROUP BY e.id
             ORDER BY e.created_at DESC, e.id DESC',
        );
        $statement->execute(['group_id' => $groupId]);

        return array_map(
            static fn (array $row): GroupExpense => new GroupExpense(
                id: (int) $row['id'],
                name: $row['name'],
                payerId: (int) $row['payer_id'],
                totalCents: (int) $row['total_cents'],
                currency: Currency::from($row['currency']),
                createdAt: new DateTimeImmutable($row['created_at']),
                shares: json_decode($row['shares'], true, flags: JSON_THROW_ON_ERROR),
            ),
            $statement->fetchAll(PDO::FETCH_ASSOC),
        );
    }

    /** @param array<int, int> $shares */
    public function create(int $groupId, string $name, int $payerId, int $totalCents, Currency $currency, array $shares): void
    {
        $database = Database::connection();
        $database->beginTransaction();
        try {
            $statement = $database->prepare(
                'INSERT INTO group_expenses (group_id, name, payer_id, total_cents, currency)
                 VALUES (:group_id, :name, :payer_id, :total_cents, :currency)
                 RETURNING id',
            );
            $statement->execute([
                'group_id' => $groupId,
                'name' => $name,
                'payer_id' => $payerId,
                'total_cents' => $totalCents,
                'currency' => $currency->value,
            ]);
            $expenseId = (int) $statement->fetchColumn();

            $share = $database->prepare(
                'INSERT INTO group_expense_shares (expense_id, user_id, amount_cents)
                 VALUES (:expense_id, :user_id, :amount_cents)',
            );
            foreach ($shares as $userId => $amountCents) {
                $share->execute([
                    'expense_id' => $expenseId,
                    'user_id' => $userId,
                    'amount_cents' => $amountCents,
                ]);
            }
            $database->commit();
        } catch (Throwable $exception) {
            $database->rollBack();
            throw $exception;
        }
    }
}
