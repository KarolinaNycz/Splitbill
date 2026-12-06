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

    /**
     * Offsets mutual debts within each group and currency before totaling the user's balances.
     *
     * @return array<string, array{toPayCents: int, toReceiveCents: int, netCents: int}>
     */
    public function balancesForUser(int $userId): array
    {
        $statement = Database::connection()->prepare(
            'WITH movements AS (
                 SELECT e.group_id, e.currency, s.user_id AS counterparty_id, s.amount_cents AS amount
                 FROM group_expenses e
                 JOIN group_expense_shares s ON s.expense_id = e.id
                 WHERE e.payer_id = :payer_id AND s.user_id <> e.payer_id AND s.amount_cents > 0

                 UNION ALL

                 SELECT e.group_id, e.currency, e.payer_id AS counterparty_id, -s.amount_cents AS amount
                 FROM group_expenses e
                 JOIN group_expense_shares s ON s.expense_id = e.id
                 WHERE s.user_id = :participant_id AND e.payer_id <> s.user_id AND s.amount_cents > 0
             ), counterparty_balances AS (
                 SELECT currency, SUM(amount) AS net_amount
                 FROM movements
                 GROUP BY group_id, currency, counterparty_id
             )
             SELECT currency,
                    SUM(GREATEST(-net_amount, 0)) AS to_pay_cents,
                    SUM(GREATEST(net_amount, 0)) AS to_receive_cents,
                    SUM(net_amount) AS net_cents
             FROM counterparty_balances
             GROUP BY currency
             ORDER BY currency',
        );
        $statement->execute(['payer_id' => $userId, 'participant_id' => $userId]);

        $balances = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $balances[$row['currency']] = [
                'toPayCents' => (int) $row['to_pay_cents'],
                'toReceiveCents' => (int) $row['to_receive_cents'],
                'netCents' => (int) $row['net_cents'],
            ];
        }

        return $balances;
    }

    /** @return list<array{groupId: int, groupName: string, name: string, totalCents: int, currency: string, createdAt: DateTimeImmutable}> */
    public function findRecentForMember(int $userId): array
    {
        $statement = Database::connection()->prepare(
            'SELECT g.id AS group_id, g.name AS group_name, e.name, e.total_cents, e.currency, e.created_at
             FROM group_expenses e
             JOIN expense_groups g ON g.id = e.group_id
             LEFT JOIN expense_group_members m ON m.group_id = g.id AND m.user_id = :member_id
             WHERE g.owner_id = :owner_id OR m.user_id IS NOT NULL
             ORDER BY e.created_at DESC, e.id DESC
             LIMIT 5',
        );
        $statement->execute(['owner_id' => $userId, 'member_id' => $userId]);

        return array_map(static fn (array $row): array => [
            'groupId' => (int) $row['group_id'],
            'groupName' => $row['group_name'],
            'name' => $row['name'],
            'totalCents' => (int) $row['total_cents'],
            'currency' => $row['currency'],
            'createdAt' => new DateTimeImmutable($row['created_at']),
        ], $statement->fetchAll(PDO::FETCH_ASSOC));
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
