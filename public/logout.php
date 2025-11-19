<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/lib/logger.php';

$user = auth_user();
auth_logout();
logger('info', 'user.logged_out', ['user' => $user]);

header('Location: /login.php');
exit;
