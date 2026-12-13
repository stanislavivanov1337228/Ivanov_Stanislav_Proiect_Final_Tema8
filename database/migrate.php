<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);
if (is_file($root . '/.env')) {
    Dotenv\Dotenv::createImmutable($root)->safeLoad();
}

$db = App\Config\Database::connection();
$db->exec(
    'CREATE TABLE IF NOT EXISTS migrations (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        migration VARCHAR(190) NOT NULL UNIQUE,
        executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB'
);

$files = glob(__DIR__ . '/migrations/*.sql') ?: [];
sort($files, SORT_STRING);

foreach ($files as $file) {
    $name = basename($file);
    $check = $db->prepare('SELECT 1 FROM migrations WHERE migration = ?');
    $check->execute([$name]);
    if ($check->fetchColumn()) {
        continue;
    }

    $sql = file_get_contents($file);
    if ($sql === false) {
        throw new RuntimeException('Nu pot citi migrarea ' . $name);
    }

    // MySQL poate face implicit COMMIT la DDL; nu învelim CREATE TABLE în tranzacție.
    $db->exec($sql);
    $insert = $db->prepare('INSERT INTO migrations(migration) VALUES (?)');
    $insert->execute([$name]);
    echo "Aplicată: {$name}\n";
}

echo "Migrațiile sunt la zi.\n";
