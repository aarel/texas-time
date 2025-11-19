<?php

declare(strict_types=1);

/**
 * Lightweight session-backed authentication helpers.
 * Credentials are loaded from config/auth.php (env overrides).
 */
$authConfig = require __DIR__ . '/../config/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    $sessionPath = __DIR__ . '/../storage/sessions';
    if (! is_dir($sessionPath)) {
        mkdir($sessionPath, 0777, true);
    }
    session_save_path($sessionPath);
    session_start();
}

function auth_attempt(string $username, string $password): bool
{
    global $authConfig;

    if ($username === $authConfig['username'] && $password === $authConfig['password']) {
        $_SESSION['auth_user'] = $username;

        return true;
    }

    return false;
}

function auth_user(): ?string
{
    return $_SESSION['auth_user'] ?? null;
}

function auth_check(): bool
{
    return auth_user() !== null;
}

function auth_require(): void
{
    if (auth_check()) {
        return;
    }

    $_SESSION['intended'] = $_SERVER['REQUEST_URI'] ?? '/';
    header('Location: /login.php');
    exit;
}

function auth_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}
