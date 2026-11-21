<?php
declare(strict_types=1);

namespace NaijaSolarShop\Core;

use PDO;
use RuntimeException;

final class MigrationRunner
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @return list<string> Names of migrations applied during this run. */
    public function migrate(string $directory): array
    {
        $this->pdo->exec(<<<'SQL'
            CREATE TABLE IF NOT EXISTS schema_migrations (
                migration VARCHAR(190) NOT NULL PRIMARY KEY,
                checksum CHAR(64) NOT NULL,
                applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL);

        $files = glob(rtrim($directory, '/\\') . DIRECTORY_SEPARATOR . '*.sql') ?: [];
        sort($files, SORT_STRING);
        $appliedNow = [];
        $find = $this->pdo->prepare('SELECT checksum FROM schema_migrations WHERE migration = ?');
        $record = $this->pdo->prepare('INSERT INTO schema_migrations (migration, checksum) VALUES (?, ?)');

        foreach ($files as $file) {
            $name = basename($file);
            $sql = file_get_contents($file);
            if ($sql === false || trim($sql) === '') {
                throw new RuntimeException("Migration {$name} is empty or unreadable.");
            }
            $checksum = hash('sha256', $sql);

            $find->execute([$name]);
            $existingChecksum = $find->fetchColumn();
            if ($existingChecksum !== false) {
                if (!hash_equals((string) $existingChecksum, $checksum)) {
                    throw new RuntimeException("Applied migration {$name} has changed; create a new migration instead.");
                }
                continue;
            }

            // MySQL DDL commits implicitly; each migration file therefore contains one DDL statement.
            $this->pdo->exec($sql);
            $record->execute([$name, $checksum]);
            $appliedNow[] = $name;
        }

        return $appliedNow;
    }
}
