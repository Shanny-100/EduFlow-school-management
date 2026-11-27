<?php
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
}

function availableUserRoles(): array
{
    return ['Administrator', 'Bursar', 'Cashier', 'Head Teacher', 'Auditor'];
}

function normalizeUserRole(mixed $role): string
{
    if (!is_string($role)) {
        return '';
    }

    $normalized = trim($role);
    $aliases = [
        'admin' => 'Administrator',
        'administrator' => 'Administrator',
        'bursar' => 'Bursar',
        'cashier' => 'Cashier',
        'head teacher' => 'Head Teacher',
        'head_teacher' => 'Head Teacher',
        'auditor' => 'Auditor',
    ];

    $key = strtolower(str_replace('_', ' ', $normalized));
    if (isset($aliases[$key])) {
        return $aliases[$key];
    }

    return in_array($normalized, availableUserRoles(), true) ? $normalized : '';
}

function roleDashboardMap(): array
{
    return [
        'Administrator' => 'dashboard.php',
        'Bursar' => 'invoices.php',
        'Cashier' => 'payments.php',
        'Head Teacher' => 'students.php',
        'Auditor' => 'reports.php',
    ];
}

function dashboardPageForRole(string $role): string
{
    $map = roleDashboardMap();
    if (!isset($map[$role])) {
        throw new InvalidArgumentException('No dashboard is configured for this role.');
    }

    return $map[$role];
}

function allowedPagesForRole(string $role): array
{
    return match ($role) {
        'Administrator' => ['dashboard.php', 'students.php', 'invoices.php', 'payments.php', 'expenses.php', 'sponsors.php', 'admin-records.php', 'reports.php'],
        'Bursar' => ['invoices.php'],
        'Cashier' => ['payments.php'],
        'Head Teacher' => ['students.php'],
        'Auditor' => ['reports.php', 'admin-records.php'],
        default => [],
    };
}

function requirePageAccess(string $pageName): void
{
    $user = currentUser();
    if ($user === null) {
        header('Location: login.php');
        exit;
    }

    $allowedPages = allowedPagesForRole($user['role']);
    if (!in_array($pageName, $allowedPages, true)) {
        header('Location: ' . dashboardPageForRole($user['role']));
        exit;
    }
}

function loginUser(mixed $email, mixed $password, mixed $role): array
{
    $normalizedRole = normalizeUserRole($role);

    if (!is_string($email) || !is_string($password) || $normalizedRole === '') {
        return ['success' => false, 'message' => 'Select a valid role and enter your email and password.'];
    }

    $normalizedEmail = strtolower(trim($email));

    if (!filter_var($normalizedEmail, FILTER_VALIDATE_EMAIL) || $password === '') {
        return ['success' => false, 'message' => 'Select a valid role and enter your email and password.'];
    }

    $user = Database::fetchOne(
        'SELECT user_id AS id, full_name, email, password_hash, role, is_active
         FROM users WHERE email = :email LIMIT 1',
        [':email' => $normalizedEmail]
    );

    if (!$user || (int) $user['is_active'] !== 1
        || normalizeUserRole($user['role']) !== $normalizedRole
        || !password_verify($password, $user['password_hash'])) {
        return ['success' => false, 'message' => 'Invalid role, email, or password.'];
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'name' => $user['full_name'],
        'email' => $user['email'],
        'role' => normalizeUserRole($user['role']),
    ];

    return ['success' => true, 'message' => 'Login successful.'];
}

function requestPasswordReset(string $email, string $role): array
{
    $normalizedRole = normalizeUserRole($role);
    $normalizedEmail = strtolower(trim($email));

    if ($normalizedRole === '' || !filter_var($normalizedEmail, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Please select a valid role and enter your email address.'];
    }

    $user = Database::fetchOne(
        'SELECT user_id AS id, full_name, email, role
         FROM users WHERE email = :email LIMIT 1',
        [':email' => $normalizedEmail]
    );

    if (!$user || normalizeUserRole($user['role']) !== $normalizedRole) {
        return ['success' => false, 'message' => 'We could not find an account for that role and email.'];
    }

    $temporaryPassword = bin2hex(random_bytes(4));
    $temporaryPassword = substr(strtoupper($temporaryPassword), 0, 8);
    $newHash = password_hash($temporaryPassword, PASSWORD_BCRYPT);

    Database::execute(
        'UPDATE users SET password_hash = :password_hash, updated_at = NOW() WHERE user_id = :id',
        [
            ':password_hash' => $newHash,
            ':id' => (int) $user['id'],
        ]
    );

    return [
        'success' => true,
        'message' => 'Your password has been reset successfully. Use this temporary password to sign in, then change it from your profile.',
        'temporary_password' => $temporaryPassword,
    ];
}

function requireAuth(): void
{
    if (currentUser() === null) {
        header('Location: login.php');
        exit;
    }
}

function logoutUser(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}

function currentUser(): ?array
{
    $user = $_SESSION['user'] ?? null;
    if (!is_array($user) || !isset($user['id'], $user['name'], $user['email'], $user['role'])
        || !is_int($user['id']) || !is_string($user['name'])
        || !is_string($user['email']) || !is_string($user['role'])
        || !in_array($user['role'], availableUserRoles(), true)) {
        return null;
    }

    return $user;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(mixed $token): bool
{
    return is_string($token) && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}
