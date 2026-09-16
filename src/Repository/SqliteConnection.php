<?php

declare(strict_types=1);

namespace Sepe\Repository;

use PDO;
use RuntimeException;

final class SqliteConnection
{
    public static function connect(string $path): PDO
    {
        $dir = dirname($path);
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException('No se pudo crear el directorio SQLite: ' . $dir);
        }

        $pdo = new PDO('sqlite:' . $path, options: [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON');
        self::migrate($pdo);

        return $pdo;
    }

    private static function migrate(PDO $pdo): void
    {
        $pdo->exec(
            <<<SQL
            CREATE TABLE IF NOT EXISTS local_sepe_config (
                name TEXT PRIMARY KEY,
                value TEXT NOT NULL
            );

            CREATE TABLE IF NOT EXISTS local_sepe_action (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                origen TEXT NOT NULL,
                codigo TEXT NOT NULL,
                courseid INTEGER NOT NULL DEFAULT 0,
                situation TEXT NOT NULL DEFAULT '00',
                specialtyorigin TEXT NOT NULL DEFAULT '00',
                professionalarea TEXT NOT NULL DEFAULT '0000',
                specialtycode TEXT NOT NULL DEFAULT '00000000000000',
                duration INTEGER NOT NULL DEFAULT 0,
                startdate TEXT NOT NULL DEFAULT '01/01/1970',
                enddate TEXT NOT NULL DEFAULT '01/01/1970',
                fullitinerary TEXT NOT NULL DEFAULT 'NO',
                financingtype TEXT NOT NULL DEFAULT '00',
                attendees INTEGER NOT NULL DEFAULT 0,
                name TEXT NOT NULL DEFAULT '-',
                generalinfo TEXT,
                schedule TEXT,
                requirements TEXT,
                contact TEXT,
                payload TEXT NOT NULL,
                timecreated INTEGER NOT NULL,
                timemodified INTEGER NOT NULL,
                UNIQUE (origen, codigo)
            );

            CREATE TABLE IF NOT EXISTS local_sepe_user (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                userid INTEGER NOT NULL UNIQUE,
                documenttype TEXT NOT NULL DEFAULT 'D',
                documentnumber TEXT NOT NULL,
                documentletter TEXT NOT NULL,
                keycompetences TEXT NOT NULL DEFAULT '00',
                timemodified INTEGER NOT NULL
            );
            SQL
        );
    }
}
