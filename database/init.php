<?php
$dbFile = __DIR__ . '/../app/database.sqlite';

if (in_array('--reset', $argv ?? [], true) && file_exists($dbFile)) {
    unlink($dbFile);
}

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

foreach (['schema_auth', 'schema_events', 'seed_auth', 'seed_events'] as $name) {
    $pdo->exec(file_get_contents(__DIR__ . "/$name.sql"));
    echo "OK $name\n";
}
