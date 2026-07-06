<?php

// Force testing environment before Laravel boots.
// Laravel's env() helper checks $_ENV and $_SERVER, NOT getenv().
// putenv() only sets getenv(), so we must also set $_ENV and $_SERVER explicitly.

$testVars = [
    'APP_ENV' => 'testing',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => ':memory:',
    'CACHE_STORE' => 'array',
    'SESSION_DRIVER' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'MAIL_MAILER' => 'array',
];

foreach ($testVars as $key => $value) {
    putenv("$key=$value");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

// Now load the autoloader so PHPUnit can find test classes
require __DIR__ . '/../vendor/autoload.php';
