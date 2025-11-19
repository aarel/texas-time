<?php

test('stores appointments using repository timezone format', function () {
    $data = [
        'title' => 'Inspection',
        'client_name' => 'Jordan Woods',
        'location' => 'Austin HQ',
        'start_at' => '2024-05-01T09:30',
        'end_at' => '2024-05-01T10:30',
        'notes' => 'Bring disclosures',
    ];

    $id = AppointmentController::store($data);

    $record = Database::connection()
        ->query('SELECT * FROM appointments WHERE id = ' . (int) $id)
        ->fetch();

    expect($record)->not->toBeFalse();
    expect($record['start_at'])->toBe('2024-05-01 09:30:00');
    expect($record['end_at'])->toBe('2024-05-01 10:30:00');
});

test('normalizes timezone-aware timestamps into app timezone', function () {
    $id = AppointmentController::store([
        'title' => 'Virtual tour',
        'client_name' => 'Morgan Pace',
        'location' => 'Remote',
        'start_at' => '2024-05-01T15:00:00+00:00',
        'end_at' => '2024-05-01T16:30:00+00:00',
        'notes' => null,
    ]);

    $record = Database::connection()
        ->query('SELECT * FROM appointments WHERE id = ' . (int) $id)
        ->fetch();

    expect($record)->not->toBeFalse();
    // Central Time during May is CDT (UTC-5).
    expect($record['start_at'])->toBe('2024-05-01 10:00:00');
    expect($record['end_at'])->toBe('2024-05-01 11:30:00');
});

test('rejects payloads missing required fields', function () {
    expect(fn () => AppointmentController::store([
        'title' => 'No client',
        'start_at' => '2024-05-01T09:00',
        'end_at' => '2024-05-01T10:00',
    ]))->toThrow(InvalidArgumentException::class, 'Missing field: client_name');
});

test('rejects payloads where end precedes start', function () {
    expect(fn () => AppointmentController::store([
        'title' => 'Backwards',
        'client_name' => 'Alex',
        'start_at' => '2024-05-01T11:00',
        'end_at' => '2024-05-01T10:00',
    ]))->toThrow(InvalidArgumentException::class, 'End time must be after the start time.');
});
