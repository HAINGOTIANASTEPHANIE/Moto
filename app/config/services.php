<?php

declare(strict_types=1);

use flight\Engine;

/** @var Engine $app */

$databasePath = dirname(__DIR__, 2) . '/database/livraison.sqlite';

$app->register('db', PDO::class, [
    'sqlite:' . $databasePath,
    null,
    null,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ],
], static function (PDO $database): void {
    $database->exec('PRAGMA foreign_keys = ON');
});
