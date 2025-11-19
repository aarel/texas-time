<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/lib/logger.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (auth_attempt($username, $password)) {
        logger('info', 'user.logged_in', ['user' => $username, 'ip' => $_SERVER['REMOTE_ADDR'] ?? 'cli']);
        $target = $_SESSION['intended'] ?? '/index.php';
        unset($_SESSION['intended']);
        header("Location: $target");
        exit;
    }

    logger('warning', 'user.login_failed', ['user' => $username, 'ip' => $_SERVER['REMOTE_ADDR'] ?? 'cli']);
    $error = 'Invalid credentials.';
}

$pageTitle = 'Sign in';
include __DIR__ . '/../app/views/header.php';
?>
<section class="mx-auto max-w-md rounded-2xl border border-slate-100 bg-white p-8 shadow">
    <h2 class="text-2xl font-semibold text-slate-900">Sign in</h2>
    <p class="mt-1 text-sm text-slate-500">Use the credentials configured in <code>APP_USERNAME</code>/<code>APP_PASSWORD</code>.</p>

    <?php if ($error): ?>
        <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-2 text-sm text-rose-700">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form class="mt-6 space-y-4" method="POST">
        <div>
            <label class="text-sm font-medium text-slate-700" for="username">Username</label>
            <input type="text" name="username" id="username" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500" required autofocus>
        </div>
        <div>
            <label class="text-sm font-medium text-slate-700" for="password">Password</label>
            <input type="password" name="password" id="password" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500" required>
        </div>
        <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
            Sign in
        </button>
    </form>
</section>
<?php
include __DIR__ . '/../app/views/footer.php';
