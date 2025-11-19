<?php

declare(strict_types=1);

/**
 * Appends structured JSON log lines to storage/logs/app.log.
 */
function logger(string $level, string $event, array $context = []): void
{
    $logDir = __DIR__ . '/../../storage/logs';
    if (! is_dir($logDir)) {
        mkdir($logDir, 0777, true);
    }

    $record = [
        'time' => date('c'),
        'level' => $level,
        'event' => $event,
        'context' => $context,
    ];

    file_put_contents($logDir . '/app.log', json_encode($record) . PHP_EOL, FILE_APPEND);
}
