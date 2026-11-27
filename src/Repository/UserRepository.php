<?php

declare(strict_types=1);

namespace App\Repository;

use App\Database;
use PDO;

final class UserRepository
{
    public function findByEmail(string $email): ?array
    {
        $statement = Database::connection()->prepare(
            'SELECT id, email, password FROM users WHERE email = :email LIMIT 1',
        );
        $statement->execute(['email' => $email]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);

        return $user === false ? null : $user;
    }

    public function create(string $email, string $password): void
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO users (email, password) VALUES (:email, :password)',
        );
        $statement->execute([
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
    }
}
