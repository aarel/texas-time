#!/usr/bin/env php
<?php

declare(strict_types=1);

require __DIR__ . '/../app/db.php';

/**
 * Ensures the appointments schema exists and prints the active DB target.
 */
$connection = Database::connection();
$driver = $connection->getAttribute(PDO::ATTR_DRIVER_NAME);

if ($driver === 'sqlite') {
    $info = $connection->query('PRAGMA database_list')->fetch();
    $name = $info['file'] ?? 'sqlite';
} else {
    $info = $connection->query('select database() as name')->fetch();
    $name = $info['name'] ?? 'database';
}

fwrite(STDOUT, sprintf("Database ready (%s)\n", $name));
