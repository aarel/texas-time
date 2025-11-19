<?php

putenv('DB_DRIVER=sqlite');
putenv('DB_SQLITE_PATH=:memory:');

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/auth.php';

set_error_handler(function ($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) {
        return false;
    }

    throw new ErrorException($message, 0, $severity, $file, $line);
});

uses()
    ->beforeEach(function () {
        Database::connection()->exec('DELETE FROM appointments');
        $_SESSION['auth_user'] = 'test-user';
        $rateFile = __DIR__ . '/../storage/ratelimit.json';
        if (file_exists($rateFile)) {
            unlink($rateFile);
        }
    })
    ->in(__DIR__);
