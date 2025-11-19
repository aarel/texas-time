<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/auth.php';

auth_require();

$pageTitle = 'Exports & Reports';

include __DIR__ . '/../../app/views/header.php';
?>
<section class="card mb-10 p-8">
    <div class="mb-6">
        <p class="text-xs uppercase tracking-widest text-indigo-500">Ops toolkit</p>
        <h2 class="text-3xl font-semibold text-slate-900">Export appointment data</h2>
        <p class="text-sm text-slate-500">Generate CSV files for import into spreadsheets, CRMs, or reporting tools.</p>
    </div>
    <div class="space-y-6">
        <form class="rounded-xl border border-dashed border-slate-200 p-6" method="GET" action="/exports/download.php">
            <input type="hidden" name="type" value="appointments_csv">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-slate-700" for="start">Start date</label>
                    <input type="date" id="start" name="start" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="text-sm font-medium text-slate-700" for="end">End date</label>
                    <input type="date" id="end" name="end" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
            <div class="mt-6 flex flex-wrap gap-3">
                <button type="submit" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
                    Download CSV
                </button>
                <button
                    type="submit"
                    name="type"
                    value="appointments_json"
                    class="inline-flex items-center rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:border-indigo-200 hover:text-indigo-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
                >
                    Download JSON
                </button>
                <button
                    type="submit"
                    name="type"
                    value="appointments_ics"
                    class="inline-flex items-center rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:border-indigo-200 hover:text-indigo-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
                >
                    Download ICS
                </button>
            </div>
            <div class="mt-4">
                <label class="text-sm font-medium text-slate-700" for="alarm_minutes">Reminder (ICS only)</label>
                <select id="alarm_minutes" name="alarm_minutes" class="mt-1 w-full max-w-xs rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">No reminder</option>
                    <option value="15">15 minutes before</option>
                    <option value="30">30 minutes before</option>
                    <option value="60">1 hour before</option>
                </select>
            </div>
            <p class="mt-3 text-xs text-slate-500">Leave the date filters blank to export every appointment.</p>
        </form>
    </div>
</section>
<?php
include __DIR__ . '/../../app/views/footer.php';
