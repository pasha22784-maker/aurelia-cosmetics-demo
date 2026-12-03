<?php
/**
 * Database Connection Singleton (SQLite zero-config default + MySQL 8 ready)
 */

require_once __DIR__ . '/../../database/bootstrap.php';

function app_config(): array
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/config.php';
    }
    return $config;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $cfg = app_config();
    $driver = $cfg['db_driver'] ?? 'sqlite';

    if ($driver === 'mysql') {
        $m = $cfg['mysql'];
        $dsn = "mysql:host={$m['host']};port={$m['port']};dbname={$m['dbname']};charset={$m['charset']}";
        $pdo = new PDO($dsn, $m['username'], $m['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        // Auto-create tables if fresh MySQL DB, then seed demo data if empty
        try {
            $hasRoles = $pdo->query("SHOW TABLES LIKE 'roles'")->fetchColumn();
            if (!$hasRoles) {
                $sqlFile = __DIR__ . '/../../database/infinityfree_import.sql';
                if (is_file($sqlFile)) {
                    $raw = preg_replace('/^--.*$/m', '', (string)file_get_contents($sqlFile));
                    foreach (array_filter(array_map('trim', explode(';', (string)$raw))) as $stmtSql) {
                        if ($stmtSql !== '') {
                            $pdo->exec($stmtSql);
                        }
                    }
                }
            }
            seed_demo_data($pdo);
        } catch (Throwable $e) {
            throw new RuntimeException('MySQL setup error: ' . $e->getMessage());
        }
        return $pdo;
    }

    $sqlitePath = $cfg['sqlite_path'];
    $dir = dirname($sqlitePath);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $pdo = new PDO('sqlite:' . $sqlitePath, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON;');
    create_sqlite_schema($pdo);
    seed_demo_data($pdo);

    return $pdo;
}
