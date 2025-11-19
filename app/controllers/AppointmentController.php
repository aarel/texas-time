<?php

declare(strict_types=1);

require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../models/Appointment.php';

/**
 * Coordinates validation, timezone normalization, and ownership scoping
 * for appointment persistence/querying.
 */
class AppointmentController
{
    private const ISO_MINUTES = 'Y-m-d\TH:i';

    public static function all(): array
    {
        return Appointment::all(self::owner());
    }

    public static function upcoming(int $limit = 5): array
    {
        return Appointment::upcoming($limit, self::owner());
    }

    public static function between(?string $start = null, ?string $end = null): array
    {
        return Appointment::between($start, $end, self::owner());
    }

    public static function store(array $data): int
    {
        self::validate($data);
        $data['start_at'] = self::normalizeDateTime($data['start_at']);
        $data['end_at'] = self::normalizeDateTime($data['end_at']);
        $data['owner'] = self::owner();

        return Appointment::create($data);
    }

    /**
     * Ensures required fields are present and time ranges are valid.
     */
    private static function validate(array $data): void
    {
        $required = ['title', 'client_name', 'start_at', 'end_at'];

        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new InvalidArgumentException("Missing field: $field");
            }
        }

        if (strtotime($data['end_at']) <= strtotime($data['start_at'])) {
            throw new InvalidArgumentException('End time must be after the start time.');
        }
    }

    /**
     * Accepts multiple ISO/RFC formats and returns a Central Time timestamp.
     */
    private static function normalizeDateTime(string $value): string
    {
        $timezone = new DateTimeZone(date_default_timezone_get());

        $formats = [
            self::ISO_MINUTES,
            DateTimeInterface::ATOM,
            DateTimeInterface::RFC3339_EXTENDED,
        ];

        foreach ($formats as $format) {
            $parsed = DateTimeImmutable::createFromFormat($format, $value);
            if ($parsed instanceof DateTimeImmutable) {
                return $parsed->setTimezone($timezone)->format('Y-m-d H:i:s');
            }
        }

        try {
            $date = new DateTimeImmutable($value, $timezone);
        } catch (Exception $e) {
            throw new InvalidArgumentException('Invalid date value provided.', previous: $e);
        }

        return $date->setTimezone($timezone)->format('Y-m-d H:i:s');
    }
    /**
     * Returns the user key used to scope DB queries.
     */
    private static function owner(): string
    {
        return auth_user() ?? 'system';
    }
}
