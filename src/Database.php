<?php

declare(strict_types=1);

namespace App;

use PDO;
use PDOException;
use RuntimeException;

require_once dirname(__DIR__) . '/config.php';

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection === null) {
            $dsn = sprintf(
                'pgsql:host=%s;port=%d;dbname=%s;sslmode=prefer',
                DB_HOST,
                DB_PORT,
                DB_NAME,
            );

            try {
                self::$connection = new PDO(
                    $dsn,
                    DB_USERNAME,
                    DB_PASSWORD,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ],
                );
            } catch (PDOException $exception) {
                throw new RuntimeException(
                    'Nie udało się połączyć z bazą danych.',
                    0,
                    $exception,
                );
            }
        }

        return self::$connection;
    }
}
