<?php

declare(strict_types=1);

require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../models/Appointment.php';

class ExportService
{
    public static function appointments(array $filters = []): array
    {
        $start = $filters['start'] ?? null;
        $end = $filters['end'] ?? null;
        $owner = auth_user() ?? 'system';

        if ($start || $end) {
            return Appointment::between($start, $end, $owner);
        }

        return Appointment::all($owner);
    }

    /**
     * Generates a CSV of appointments with consistent headers.
     *
     * @param array{start?: string, end?: string} $filters
     */
    public static function appointmentsCsv(array $filters = []): string
    {
        $rows = self::appointments($filters);

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Title', 'Client', 'Location', 'Start', 'End', 'Notes']);

        foreach ($rows as $row) {
            fputcsv($handle, [
                $row['title'],
                $row['client_name'],
                $row['location'],
                $row['start_at'],
                $row['end_at'],
                (string) ($row['notes'] ?? ''),
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle) ?: '';
        fclose($handle);

        return $csv;
    }

    /**
     * Returns appointments as JSON-ready array with filters applied.
     *
     * @param array{start?: string, end?: string} $filters
     */
    public static function appointmentsJson(array $filters = []): array
    {
        return self::appointments($filters);
    }

    /**
     * Generates an iCalendar file of appointments.
     *
     * @param array{start?: string, end?: string} $filters
     */
    public static function appointmentsIcs(array $filters = [], ?int $alarmMinutes = null): string
    {
        $rows = self::appointments($filters);
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//TexasTime//Appointments//EN',
        ];

        foreach ($rows as $row) {
            $lines[] = 'BEGIN:VEVENT';
            $lines[] = 'UID:' . uniqid('appt-', true);
            $lines[] = 'SUMMARY:' . self::escapeIcs($row['title']);
            $lines[] = 'DTSTART:' . self::formatIcsDate($row['start_at']);
            $lines[] = 'DTEND:' . self::formatIcsDate($row['end_at']);
            $lines[] = 'LOCATION:' . self::escapeIcs($row['location'] ?? '');
            $lines[] = 'DESCRIPTION:' . self::escapeIcs($row['notes'] ?? '');
            if ($alarmMinutes !== null && $alarmMinutes > 0) {
                $lines[] = 'BEGIN:VALARM';
                $lines[] = 'TRIGGER:-PT' . $alarmMinutes . 'M';
                $lines[] = 'ACTION:DISPLAY';
                $lines[] = 'DESCRIPTION:' . self::escapeIcs($row['title']);
                $lines[] = 'END:VALARM';
            }
            $lines[] = 'END:VEVENT';
        }

        $lines[] = 'END:VCALENDAR';

        return implode("\r\n", $lines) . "\r\n";
    }

    private static function formatIcsDate(string $value): string
    {
        $timestamp = strtotime($value);
        return gmdate('Ymd\THis\Z', $timestamp);
    }

    private static function escapeIcs(?string $value): string
    {
        $value = $value ?? '';
        return addcslashes($value, ",;\\");
    }
}
