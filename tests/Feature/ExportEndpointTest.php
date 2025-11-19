<?php

function dispatchExportDownload(array $query): array
{
    $serverBackup = $_SERVER;
    $_GET = $query;

    $previousStatus = http_response_code() ?: 200;
    ob_start();
    include __DIR__ . '/../../public/exports/download.php';
    $body = ob_get_clean();
    $status = http_response_code();
    http_response_code($previousStatus);

    $_SERVER = $serverBackup;
    $_GET = [];

    return [$status, $body];
}

test('appointments CSV export returns data', function () {
    AppointmentController::store([
        'title' => 'Export-ready',
        'client_name' => 'Nia',
        'location' => 'Austin',
        'start_at' => '2024-05-12T10:00',
        'end_at' => '2024-05-12T11:00',
        'notes' => 'Bring docs',
    ]);

    [$status, $body] = dispatchExportDownload(['type' => 'appointments_csv']);

    expect($status)->toBe(200);
    $lines = array_map('trim', explode("\n", trim($body)));
    expect($lines[0])->toBe('Title,Client,Location,Start,End,Notes');
    expect(implode("\n", $lines))->toContain('Export-ready');
});

test('appointments CSV supports date filters', function () {
    AppointmentController::store(['title' => 'Outside window', 'client_name' => 'Z', 'start_at' => '2024-01-01T09:00', 'end_at' => '2024-01-01T10:00']);
    AppointmentController::store(['title' => 'Inside window', 'client_name' => 'Y', 'start_at' => '2024-02-01T09:00', 'end_at' => '2024-02-01T10:00']);

    [$status, $body] = dispatchExportDownload([
        'type' => 'appointments_csv',
        'start' => '2024-02-01',
        'end' => '2024-02-01',
    ]);

    $lines = array_map('trim', explode("\n", trim($body)));

    expect($status)->toBe(200);
    expect(implode("\n", $lines))->toContain('Inside window');
    expect(implode("\n", $lines))->not->toContain('Outside window');
});

test('appointments JSON export returns array', function () {
    AppointmentController::store(['title' => 'JSON event', 'client_name' => 'JJ', 'start_at' => '2024-03-01T09:00', 'end_at' => '2024-03-01T10:00']);

    [$status, $body] = dispatchExportDownload(['type' => 'appointments_json']);

    $payload = json_decode($body, true);
    expect($status)->toBe(200);
    expect($payload)->toBeArray();
    expect(array_column($payload, 'title'))->toContain('JSON event');
});

test('appointments ICS export returns calendar data', function () {
    AppointmentController::store(['title' => 'ICS event', 'client_name' => 'IC', 'start_at' => '2024-04-01T09:00', 'end_at' => '2024-04-01T10:00']);

    [$status, $body] = dispatchExportDownload(['type' => 'appointments_ics']);

    expect($status)->toBe(200);
    expect($body)->toContain('BEGIN:VCALENDAR');
    expect($body)->toContain('SUMMARY:ICS event');
});

test('appointments ICS export includes alarm when requested', function () {
    AppointmentController::store(['title' => 'Alarm event', 'client_name' => 'AL', 'start_at' => '2024-04-02T09:00', 'end_at' => '2024-04-02T10:00']);

    [$status, $body] = dispatchExportDownload(['type' => 'appointments_ics', 'alarm_minutes' => '30']);

    expect($status)->toBe(200);
    expect($body)->toContain('BEGIN:VALARM');
    expect($body)->toContain('TRIGGER:-PT30M');
});

test('unknown export type returns 404 JSON', function () {
    [$status, $body] = dispatchExportDownload(['type' => 'unknown']);

    $payload = json_decode($body, true);

    expect($status)->toBe(404);
    expect($payload['status'])->toBe('error');
});
