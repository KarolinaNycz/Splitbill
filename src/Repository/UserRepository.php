<?php

declare(strict_types=1);

namespace App\Repository;

use App\Database;
use App\Model\User;
use PDO;

final class UserRepository
{
    public function findByEmail(string $email): ?User
    {
        $statement = Database::connection()->prepare(
            'SELECT id, email, password, display_name FROM users WHERE email = :email LIMIT 1',
        );
        $statement->execute(['email' => $email]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        return new User(
            id: (int) $row['id'],
            email: $row['email'],
            passwordHash: $row['password'],
            displayName: $row['display_name'],
        );
    }

    public function create(string $email, string $password, ?string $displayName = null): void
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO users (email, password, display_name) VALUES (:email, :password, :display_name)',
        );
        $statement->execute([
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'display_name' => $displayName,
        ]);
    }
}
