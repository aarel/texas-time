<?php
require_once __DIR__ . '/../auth.php';
if (!isset($pageTitle)) {
    $pageTitle = 'Texas Time Scheduler';
}
$currentUser = auth_user();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($pageTitle); ?></title>
        <script src="https://cdn.tailwindcss.com/3.4.1"></script>
        <link rel="stylesheet" href="/css/tailwind.css">
        <script defer src="/js/fullcalendar.min.js"></script>
        <script defer src="/js/app.js"></script>
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900">
        <header class="bg-white shadow">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
                <div>
                    <p class="text-xs uppercase tracking-widest text-indigo-500">Texas Time</p>
                    <h1 class="text-2xl font-semibold text-slate-900 flex items-center gap-3">
                        <?= htmlspecialchars($pageTitle); ?>
                        <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold uppercase tracking-wider text-indigo-600">Beta</span>
                    </h1>
                </div>
                <nav class="flex items-center gap-4 text-sm font-medium text-slate-600">
                    <a href="/index.php" class="hover:text-indigo-600">Dashboard</a>
                    <a href="/calendar.php" class="hover:text-indigo-600">Calendar</a>
                    <a href="/exports" class="hover:text-indigo-600">Exports</a>
                    <?php if ($currentUser): ?>
                        <span class="text-xs uppercase tracking-wide text-slate-400">Signed in as <?= htmlspecialchars($currentUser); ?></span>
                        <a href="/logout.php" class="text-rose-600 hover:text-rose-500">Logout</a>
                    <?php else: ?>
                        <a href="/login.php" class="hover:text-indigo-600">Login</a>
                    <?php endif; ?>
                </nav>
            </div>
        </header>
        <main class="mx-auto max-w-6xl px-6 py-10">
