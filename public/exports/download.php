<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/services/ExportService.php';
require_once __DIR__ . '/../../app/lib/logger.php';

auth_require();

if (! function_exists('export_send_csv')) {
    function export_send_csv(string $filename, string $csv): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header(sprintf('Content-Disposition: attachment; filename="%s"', $filename));
        echo $csv;
        logger('info', 'export.csv.downloaded', ['user' => auth_user(), 'filename' => $filename]);
    }
}

if (! function_exists('export_filters')) {
    function export_filters(): array
    {
        $start = $_GET['start'] ?? null;
        $end = $_GET['end'] ?? null;

        return [
            'start' => export_normalize_date($start, false),
            'end' => export_normalize_date($end, true),
        ];
    }
}

if (! function_exists('export_alarm_minutes')) {
    function export_alarm_minutes(): ?int
    {
        if (! isset($_GET['alarm_minutes'])) {
            return null;
        }

        $value = (int) $_GET['alarm_minutes'];

        return $value > 0 ? $value : null;
    }
}

if (! function_exists('export_normalize_date')) {
    function export_normalize_date(?string $value, bool $end): ?string
    {
        if (! $value) {
            return null;
        }

        $value = trim($value);

        if ($value === '') {
            return null;
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $value . ($end ? ' 23:59:59' : ' 00:00:00');
        }

        return $value;
    }
}

$type = $_GET['type'] ?? 'appointments_csv';
$filters = export_filters();
$alarmMinutes = export_alarm_minutes();

switch ($type) {
    case 'appointments_csv':
        $csv = ExportService::appointmentsCsv($filters);
        $filename = 'appointments-' . date('Ymd-His') . '.csv';
        export_send_csv($filename, $csv);
        return;

    case 'appointments_json':
        header('Content-Type: application/json');
        echo json_encode(ExportService::appointmentsJson($filters));
        return;

    case 'appointments_ics':
        header('Content-Type: text/calendar; charset=utf-8');
        header('Content-Disposition: attachment; filename="appointments.ics"');
        echo ExportService::appointmentsIcs($filters, $alarmMinutes);
        logger('info', 'export.ics.downloaded', ['user' => auth_user(), 'alarm' => $alarmMinutes]);
        return;

    default:
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'Export not found.',
        ]);
        logger('warning', 'export.not_found', ['user' => auth_user(), 'type' => $type]);
        return;
}
