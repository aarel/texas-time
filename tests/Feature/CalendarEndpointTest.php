<?php

function dispatchCalendar(array $options): array
{
    $serverBackup = $_SERVER;
    $requestMethod = $options['method'] ?? 'GET';
    $_SERVER['REQUEST_METHOD'] = $requestMethod;

    if (isset($options['headers']['CONTENT_TYPE'])) {
        $_SERVER['CONTENT_TYPE'] = $options['headers']['CONTENT_TYPE'];
    } else {
        unset($_SERVER['CONTENT_TYPE']);
    }

    $_GET = $options['query'] ?? [];
    $_POST = $options['post'] ?? [];

    if (array_key_exists('raw', $options)) {
        $GLOBALS['__CALENDAR_RAW_INPUT'] = $options['raw'];
    } else {
        unset($GLOBALS['__CALENDAR_RAW_INPUT']);
    }

    $previousStatus = http_response_code() ?: 200;

    ob_start();
    include __DIR__ . '/../../public/calendar.php';
    $body = ob_get_clean();

    $status = http_response_code();
    http_response_code($previousStatus);

    $_SERVER = $serverBackup;
    $_GET = [];
    $_POST = [];
    unset($GLOBALS['__CALENDAR_RAW_INPUT']);

    return [$status, $body];
}

test('calendar feed endpoint outputs event JSON', function () {
    $id = AppointmentController::store([
        'title' => 'Endpoint check',
        'client_name' => 'Jess',
        'start_at' => '2024-05-02T09:00',
        'end_at' => '2024-05-02T10:00',
    ]);

    [$status, $body] = dispatchCalendar([
        'method' => 'GET',
        'query' => ['feed' => '1', 'start' => '2024-05-02 00:00:00', 'end' => '2024-05-03 00:00:00'],
    ]);

    $payload = json_decode($body, true);

    expect($status)->toBe(200);
    expect($payload)->toBeArray();
    expect(array_column($payload, 'id'))->toContain($id);
});

test('calendar POST endpoint accepts form payloads', function () {
    [$status, $body] = dispatchCalendar([
        'method' => 'POST',
        'post' => [
            'title' => 'Form event',
            'client_name' => 'Oscar',
            'start_at' => '2024-05-10T09:00',
            'end_at' => '2024-05-10T10:00',
        ],
    ]);

    $payload = json_decode($body, true);

    expect($status)->toBe(200);
    expect($payload['status'])->toBe('ok');
    expect($payload['id'])->toBeInt();
});

test('calendar POST endpoint rejects invalid JSON', function () {
    [$status, $body] = dispatchCalendar([
        'method' => 'POST',
        'headers' => ['CONTENT_TYPE' => 'application/json'],
        'raw' => '{"title":',
    ]);

    $payload = json_decode($body, true);

    expect($status)->toBe(400);
    expect($payload['status'])->toBe('error');
    expect($payload['message'])->toContain('Invalid JSON');
});
