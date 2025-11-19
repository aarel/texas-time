<?php

declare(strict_types=1);

use Throwable;

require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/controllers/AppointmentController.php';
require_once __DIR__ . '/../app/lib/logger.php';

auth_require();

$pageTitle = 'Texas Time Dashboard';
$message = null;
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        AppointmentController::store($_POST);
        logger('info', 'appointments.created', ['user' => auth_user()]);
        header('Location: /index.php?created=1');
        exit;
    } catch (Throwable $e) {
        $message = $e->getMessage();
        $messageType = 'error';
        logger('error', 'appointments.failed', ['user' => auth_user(), 'message' => $message]);
    }
}

if (isset($_GET['created'])) {
    $message = 'Appointment saved successfully.';
    $messageType = 'success';
}

$upcomingAppointments = AppointmentController::upcoming();
$allAppointments = AppointmentController::all();

include __DIR__ . '/../app/views/header.php';
?>
<section class="card mb-10 flex flex-col gap-4 p-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs uppercase tracking-widest text-indigo-500">Agent Toolkit</p>
            <h2 class="text-3xl font-semibold text-slate-900">Stay on Hill Country time</h2>
            <p class="text-sm text-slate-500">Track showings, inspections, and client follow-ups without leaving the office.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="/calendar.php" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:border-indigo-200 hover:text-indigo-600 transition-colors">
                View calendar
            </a>
            <button data-open-modal class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 transition">
                + New appointment
            </button>
        </div>
    </div>
    <dl class="grid gap-6 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-5 shadow-sm">
            <dt class="text-sm text-slate-500">Upcoming today</dt>
            <dd class="mt-2 text-3xl font-semibold text-indigo-600">
                <?= count(array_filter($upcomingAppointments, fn ($appt) => date('Y-m-d', strtotime($appt['start_at'])) === date('Y-m-d'))); ?>
            </dd>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-5 shadow-sm">
            <dt class="text-sm text-slate-500">Next 7 days</dt>
            <dd class="mt-2 text-3xl font-semibold text-indigo-600">
                <?= count($upcomingAppointments); ?>
            </dd>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-5 shadow-sm">
            <dt class="text-sm text-slate-500">Total booked</dt>
            <dd class="mt-2 text-3xl font-semibold text-indigo-600">
                <?= count($allAppointments); ?>
            </dd>
        </div>
    </dl>
</section>

<?php if ($message): ?>
    <div class="mb-6 rounded-2xl border px-4 py-3 text-sm <?= $messageType === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700'; ?>">
        <?= htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<section class="grid gap-8 lg:grid-cols-2">
    <div class="card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-indigo-500">Next on deck</p>
                <h3 class="text-xl font-semibold text-slate-900">Upcoming appointments</h3>
            </div>
            <a href="/calendar.php" class="text-sm font-medium text-indigo-600">Full calendar</a>
        </div>
        <ol class="mt-6 space-y-4">
            <?php if ($upcomingAppointments): ?>
                <?php foreach ($upcomingAppointments as $appt): ?>
                    <li class="rounded-xl border border-slate-100 p-4 hover:border-indigo-100 hover:bg-indigo-50/40 transition-colors">
                        <p class="text-sm font-semibold text-slate-900"><?= htmlspecialchars($appt['title']); ?></p>
                        <p class="text-xs uppercase tracking-wide text-slate-500">
                            <?= date('D, M j \a\t g:ia', strtotime($appt['start_at'])); ?>
                        </p>
                        <p class="text-sm text-slate-500">With <?= htmlspecialchars($appt['client_name']); ?> • <?= htmlspecialchars($appt['location'] ?: 'TBD'); ?></p>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="text-sm text-slate-500">No appointments scheduled yet.</li>
            <?php endif; ?>
        </ol>
    </div>
    <div class="card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-indigo-500">Master list</p>
                <h3 class="text-xl font-semibold text-slate-900">All appointments</h3>
            </div>
        </div>
        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="pb-2 pr-4">Title</th>
                        <th class="pb-2 pr-4">Client</th>
                        <th class="pb-2 pr-4">Start</th>
                        <th class="pb-2 pr-4">End</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if ($allAppointments): ?>
                        <?php foreach ($allAppointments as $appt): ?>
                            <tr>
                                <td class="py-3 pr-4 font-medium text-slate-900"><?= htmlspecialchars($appt['title']); ?></td>
                                <td class="py-3 pr-4 text-slate-500"><?= htmlspecialchars($appt['client_name']); ?></td>
                                <td class="py-3 pr-4 text-slate-500"><?= date('M j, g:ia', strtotime($appt['start_at'])); ?></td>
                                <td class="py-3 pr-4 text-slate-500"><?= date('M j, g:ia', strtotime($appt['end_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td class="py-3 text-slate-500" colspan="4">Add your first appointment to populate this table.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php
include __DIR__ . '/../app/views/modal_form.php';
include __DIR__ . '/../app/views/footer.php';
