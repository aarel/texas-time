#!/usr/bin/env php
<?php

declare(strict_types=1);

require __DIR__ . '/../app/auth.php';
require __DIR__ . '/../app/controllers/AppointmentController.php';

/**
 * Seeds the appointments table with demo data for the current environment.
 * Usage: npm run seed -- --random=5
 */
$_SESSION['auth_user'] = 'seed-script';

$options = getopt('', ['random::']);
$randomCount = isset($options['random']) ? (int) $options['random'] : 0;

$fixtures = [
    [
        'title' => 'Neighborhood tour',
        'client_name' => 'Jamie Ray',
        'location' => 'San Marcos',
        'start_at' => date('Y-m-d\TH:i', strtotime('+1 day 09:00')),
        'end_at' => date('Y-m-d\TH:i', strtotime('+1 day 10:30')),
        'notes' => 'Bring drone shots',
    ],
    [
        'title' => 'Inspection follow-up',
        'client_name' => 'Morgan Lee',
        'location' => 'Austin HQ',
        'start_at' => date('Y-m-d\TH:i', strtotime('+2 days 13:00')),
        'end_at' => date('Y-m-d\TH:i', strtotime('+2 days 13:45')),
        'notes' => 'Confirm repairs list',
    ],
    [
        'title' => 'Closing prep',
        'client_name' => 'Skylar Avila',
        'location' => 'New Braunfels',
        'start_at' => date('Y-m-d\TH:i', strtotime('+3 days 15:00')),
        'end_at' => date('Y-m-d\TH:i', strtotime('+3 days 16:00')),
        'notes' => 'Collect warranty docs',
    ],
];

Database::connection()->exec('DELETE FROM appointments');

foreach ($fixtures as $fixture) {
    AppointmentController::store($fixture);
}

for ($i = 0; $i < $randomCount; $i++) {
    $start = strtotime(sprintf('+%d days %02d:00', rand(4, 14), rand(8, 17)));
    AppointmentController::store([
        'title' => 'Client meeting ' . ($i + 1),
        'client_name' => 'Prospect ' . chr(65 + ($i % 26)),
        'location' => ['Austin', 'San Marcos', 'New Braunfels'][array_rand([0, 1, 2])],
        'start_at' => date('Y-m-d\TH:i', $start),
        'end_at' => date('Y-m-d\TH:i', $start + 3600),
        'notes' => null,
    ]);
}

$count = Database::connection()->query('SELECT COUNT(*) as total FROM appointments')->fetch()['total'] ?? 0;
fwrite(STDOUT, sprintf("Seeded %d appointments\n", $count));
