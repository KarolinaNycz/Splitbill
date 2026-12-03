<?php

declare(strict_types=1);

namespace App\Repository;

use App\Database;
use App\Model\ExpenseGroup;
use DateTimeImmutable;
use PDO;

final class ExpenseGroupRepository
{
    /** @return list<ExpenseGroup> */
    public function findByMember(int $userId): array
    {
        $statement = Database::connection()->prepare(
            'SELECT g.id, g.owner_id, g.name, g.description, g.created_at
             FROM expense_groups g
             LEFT JOIN expense_group_members m ON m.group_id = g.id AND m.user_id = :member_id
             WHERE g.owner_id = :owner_id OR m.user_id IS NOT NULL
             ORDER BY g.created_at DESC, g.id DESC',
        );
        $statement->execute(['owner_id' => $userId, 'member_id' => $userId]);

        return array_map($this->mapRow(...), $statement->fetchAll(PDO::FETCH_ASSOC));
    }

    public function findForMember(int $id, int $userId): ?ExpenseGroup
    {
        $statement = Database::connection()->prepare(
            'SELECT g.id, g.owner_id, g.name, g.description, g.created_at
             FROM expense_groups g
             LEFT JOIN expense_group_members m ON m.group_id = g.id AND m.user_id = :member_id
             WHERE g.id = :id AND (g.owner_id = :owner_id OR m.user_id IS NOT NULL)',
        );
        $statement->execute(['id' => $id, 'owner_id' => $userId, 'member_id' => $userId]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : $this->mapRow($row);
    }

    public function create(int $ownerId, string $name, ?string $description): int
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO expense_groups (owner_id, name, description)
             VALUES (:owner_id, :name, :description)
             RETURNING id',
        );
        $statement->execute([
            'owner_id' => $ownerId,
            'name' => $name,
            'description' => $description,
        ]);

        return (int) $statement->fetchColumn();
    }

    /** @return array<int, string> User IDs mapped to display labels. */
    public function members(int $groupId): array
    {
        $statement = Database::connection()->prepare(
            'SELECT u.id, COALESCE(u.display_name, u.email)
             FROM users u
             JOIN (
                 SELECT owner_id AS user_id FROM expense_groups WHERE id = :owned_group
                 UNION
                 SELECT user_id FROM expense_group_members WHERE group_id = :member_group
             ) m ON m.user_id = u.id
             ORDER BY u.id',
        );
        $statement->execute(['owned_group' => $groupId, 'member_group' => $groupId]);

        return $statement->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function addMember(int $groupId, int $userId): void
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO expense_group_members (group_id, user_id)
             VALUES (:group_id, :user_id)
             ON CONFLICT DO NOTHING',
        );
        $statement->execute(['group_id' => $groupId, 'user_id' => $userId]);
    }

    /** @param array<string, mixed> $row */
    private function mapRow(array $row): ExpenseGroup
    {
        return new ExpenseGroup(
            id: (int) $row['id'],
            ownerId: (int) $row['owner_id'],
            name: $row['name'],
            description: $row['description'],
            createdAt: new DateTimeImmutable($row['created_at']),
        );
    }
}
