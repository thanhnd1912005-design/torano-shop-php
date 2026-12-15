<?php

declare(strict_types=1);

namespace Torano\Database;

use PDO;

final class Connection
{
    public static function create(array $configuration): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $configuration['host'],
            $configuration['port'],
            $configuration['database'],
            $configuration['charset']
        );

        return new PDO($dsn, $configuration['username'], $configuration['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}