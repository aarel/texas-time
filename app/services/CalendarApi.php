<?php

declare(strict_types=1);

require_once __DIR__ . '/../controllers/AppointmentController.php';

class CalendarApi
{
    public static function feed(?string $start = null, ?string $end = null): array
    {
        return AppointmentController::between($start, $end);
    }

    public static function store(array $payload): array
    {
        $id = AppointmentController::store($payload);

        return [
            'status' => 'ok',
            'id' => $id,
        ];
    }
}
