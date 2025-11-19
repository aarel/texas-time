<section id="appointment-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 p-6">
    <div class="mx-auto max-w-xl rounded-2xl bg-white p-8 shadow-2xl">
        <div class="mb-6 flex items-start justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-indigo-500">New Appointment</p>
                <h2 class="text-2xl font-semibold text-slate-900">Schedule time with a client</h2>
                <p class="text-sm text-slate-500">Capture the essentials so the team can follow through.</p>
            </div>
            <button type="button" data-close-modal class="rounded-full border border-slate-200 p-2 text-slate-500 hover:text-slate-700">&times;</button>
        </div>
        <form id="appointment-form" method="POST" action="/index.php" class="space-y-4">
            <div>
                <label class="text-sm font-medium text-slate-700" for="title">Appointment Title</label>
                <input type="text" id="title" name="title" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Walk-through at Canyon Lake" required>
            </div>
            <div>
                <label class="text-sm font-medium text-slate-700" for="client_name">Client Name</label>
                <input type="text" id="client_name" name="client_name" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Jamie Santos" required>
            </div>
            <div>
                <label class="text-sm font-medium text-slate-700" for="location">Location</label>
                <input type="text" id="location" name="location" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="123 River Ranch Rd">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-slate-700" for="start_at">Start</label>
                    <input type="datetime-local" id="start_at" name="start_at" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                </div>
                <div>
                    <label class="text-sm font-medium text-slate-700" for="end_at">End</label>
                    <input type="datetime-local" id="end_at" name="end_at" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                </div>
            </div>
            <div>
                <label class="text-sm font-medium text-slate-700" for="notes">Notes</label>
                <textarea id="notes" name="notes" rows="3" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Gate code, staging reminders, etc."></textarea>
            </div>
            <div class="flex items-center justify-end gap-3">
                <button type="button" data-close-modal class="text-sm font-medium text-slate-500 hover:text-slate-700">Cancel</button>
                <button type="submit" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Add Appointment</button>
            </div>
        </form>
    </div>
</section>
