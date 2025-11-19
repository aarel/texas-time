<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/controllers/AppointmentController.php';
require_once __DIR__ . '/../app/services/CalendarApi.php';
require_once __DIR__ . '/../app/lib/logger.php';
require_once __DIR__ . '/../app/lib/RateLimiter.php';

auth_require();

if (! function_exists('calendar_raw_input')) {
    function calendar_raw_input(): string
    {
        if (array_key_exists('__CALENDAR_RAW_INPUT', $GLOBALS)) {
            return (string) $GLOBALS['__CALENDAR_RAW_INPUT'];
        }

        return file_get_contents('php://input') ?: '';
    }
}

if (! function_exists('calendar_json_response')) {
    function calendar_json_response(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($payload);
    }
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET' && isset($_GET['feed'])) {
    $events = CalendarApi::feed($_GET['start'] ?? null, $_GET['end'] ?? null);
    calendar_json_response($events);

    return;
}

if ($method === 'POST') {
    $payload = $_POST;
    if (empty($payload) && str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
        try {
            $payload = json_decode(calendar_raw_input(), true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            calendar_json_response(['status' => 'error', 'message' => 'Invalid JSON payload.'], 400);
            logger('warning', 'calendar.invalid_json', ['user' => auth_user()]);

            return;
        }
    }

    $rateKey = 'calendar:' . ($_SERVER['REMOTE_ADDR'] ?? 'cli');
    if (! RateLimiter::hit($rateKey, 20, 60)) {
        calendar_json_response(['status' => 'error', 'message' => 'Too many requests. Try again shortly.'], 429);
        logger('warning', 'rate.limit', ['user' => auth_user(), 'key' => $rateKey]);

        return;
    }

    try {
        $response = CalendarApi::store($payload ?? []);
        logger('info', 'calendar.created', ['user' => auth_user()]);
        calendar_json_response($response);
    } catch (\Throwable $e) {
        logger('error', 'calendar.failed', ['user' => auth_user(), 'message' => $e->getMessage()]);
        calendar_json_response(['status' => 'error', 'message' => $e->getMessage()], 422);
    }

    return;
}

$pageTitle = 'Calendar View';
include __DIR__ . '/../app/views/header.php';
$appointments = AppointmentController::all();
?>
<section class="card p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-xs uppercase tracking-wide text-indigo-500">Full view</p>
            <h2 class="text-2xl font-semibold text-slate-900">Live appointment calendar</h2>
        </div>
        <button data-open-modal class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 transition">
            + Add appointment
        </button>
    </div>
    <div class="mt-6" id="calendar" data-feed="/calendar.php?feed=1" data-appointments='<?= json_encode($appointments, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>'></div>
</section>

<?php
include __DIR__ . '/../app/views/modal_form.php';
include __DIR__ . '/../app/views/footer.php';
