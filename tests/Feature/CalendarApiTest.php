<?php

test('calendar feed returns events between range', function () {
    $ids = [
        AppointmentController::store([
            'title' => 'Outside',
            'client_name' => 'Tori',
            'start_at' => '2024-05-01T08:00',
            'end_at' => '2024-05-01T09:00',
        ]),
        AppointmentController::store([
            'title' => 'Inside window',
            'client_name' => 'Dee',
            'start_at' => '2024-05-02T10:00',
            'end_at' => '2024-05-02T11:00',
        ]),
    ];

    $events = CalendarApi::feed('2024-05-02 00:00:00', '2024-05-03 00:00:00');

    expect($events)->toHaveCount(1);
    expect($events[0]['id'])->toBe($ids[1]);
});

test('calendar store endpoint returns success payload', function () {
    $response = CalendarApi::store([
        'title' => 'Calendar create',
        'client_name' => 'Remy',
        'start_at' => '2024-06-01T09:00',
        'end_at' => '2024-06-01T10:00',
    ]);

    expect($response['status'])->toBe('ok');
    expect($response['id'])->toBeInt();
});

test('calendar feed handles open-ended ranges', function () {
    $inside = AppointmentController::store([
        'title' => 'Inside',
        'client_name' => 'Mia',
        'start_at' => '2024-05-04T08:00',
        'end_at' => '2024-05-04T09:00',
    ]);

    AppointmentController::store([
        'title' => 'Far future',
        'client_name' => 'Leo',
        'start_at' => '2024-06-04T08:00',
        'end_at' => '2024-06-04T09:00',
    ]);

    $events = CalendarApi::feed('2024-05-01 00:00:00', null);

    expect(array_column($events, 'id'))->toContain($inside);
});

test('calendar store bubbles validation errors', function () {
    expect(fn () => CalendarApi::store([
        'title' => 'Missing stuff',
        'start_at' => '2024-05-01T09:00',
        'end_at' => '2024-05-01T10:00',
    ]))->toThrow(InvalidArgumentException::class);
});
