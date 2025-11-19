<?php

test('between filters appointments within bounds', function () {
    $fixtures = [
        ['title' => 'Early', 'client_name' => 'A', 'start_at' => '2024-05-01T08:00', 'end_at' => '2024-05-01T09:00'],
        ['title' => 'Window', 'client_name' => 'B', 'start_at' => '2024-05-02T10:00', 'end_at' => '2024-05-02T11:00'],
        ['title' => 'Late', 'client_name' => 'C', 'start_at' => '2024-05-05T10:00', 'end_at' => '2024-05-05T11:00'],
    ];

    foreach ($fixtures as $data) {
        AppointmentController::store($data);
    }

    $results = Appointment::between('2024-05-02 00:00:00', '2024-05-03 00:00:00', 'test-user');

    expect($results)->toHaveCount(1);
    expect($results[0]['title'])->toBe('Window');
});

test('between handles open-end ranges', function () {
    AppointmentController::store(['title' => 'Start', 'client_name' => 'A', 'start_at' => '2024-07-01T09:00', 'end_at' => '2024-07-01T10:00']);
    AppointmentController::store(['title' => 'Later', 'client_name' => 'B', 'start_at' => '2024-07-03T09:00', 'end_at' => '2024-07-03T10:00']);

    $results = Appointment::between('2024-07-02 00:00:00', null, 'test-user');

    expect($results)->toHaveCount(1);
    expect($results[0]['title'])->toBe('Later');
});

test('between ignores appointments owned by other users', function () {
    AppointmentController::store(['title' => 'Mine', 'client_name' => 'A', 'start_at' => '2024-08-01T09:00', 'end_at' => '2024-08-01T10:00']);
    $_SESSION['auth_user'] = 'second-user';
    AppointmentController::store(['title' => 'Other', 'client_name' => 'B', 'start_at' => '2024-08-01T11:00', 'end_at' => '2024-08-01T12:00']);
    $_SESSION['auth_user'] = 'test-user';

    $results = Appointment::between('2024-08-01 00:00:00', null, 'test-user');

    expect($results)->toHaveCount(1);
    expect($results[0]['title'])->toBe('Mine');
});
