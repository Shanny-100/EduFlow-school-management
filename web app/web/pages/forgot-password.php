<?php
require_once __DIR__ . '/../../backend/includes/auth.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($_POST['action'] ?? '') === 'logout') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid security token. Refresh the page and try again.');
    }
    logoutUser();
    header('Location: login.php');
    exit;
}

$user = currentUser();
if ($user !== null) {
    header('Location: ' . dashboardPageForRole($user['role']));
    exit;
}

$message = '';
$messageType = 'error';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $message = 'Your session could not be verified. Refresh the page and try again.';
    } else {
        $result = requestPasswordReset($_POST['email'] ?? '', $_POST['role'] ?? '');
        $message = $result['message'];
        $messageType = $result['success'] ? 'success' : 'error';
        if ($result['success']) {
            $temporaryPassword = $result['temporary_password'] ?? '';
            $message .= $temporaryPassword !== '' ? ' Temporary password: ' . $temporaryPassword : '';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduFlow | Forgot Password</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-body" data-theme="light">
    <div class="login-panel reset-panel">
        <div class="login-illustration">
            <div class="brand">
                <div class="brand-mark">E</div>
                <span>EduFlow</span>
            </div>
            <div>
                <h2>Reset access</h2>
                <p>Choose your role and email address, and we will generate a temporary password so you can sign back in securely.</p>
            </div>
            <ul class="login-points">
                <li>Secure role-aware account lookup</li>
                <li>Temporary password reset for all staff roles</li>
                <li>Fast return to your dashboard</li>
            </ul>
        </div>

        <div class="login-form-wrap">
            <form class="login-form" action="forgot-password.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                <p class="eyebrow">Account recovery</p>
                <h3>Forgot password</h3>

                <?php if ($message !== ''): ?>
                    <div class="alert <?= htmlspecialchars($messageType) ?>"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>

                <div class="form-row">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="" disabled <?= empty($_POST['role']) ? 'selected' : '' ?>>Choose your role</option>
                        <?php foreach (availableUserRoles() as $role): ?>
                            <option value="<?= htmlspecialchars($role, ENT_QUOTES, 'UTF-8') ?>" <?= ($_POST['role'] ?? '') === $role ? 'selected' : '' ?>><?= htmlspecialchars($role, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Enter your email" required autocomplete="username">
                </div>

                <div class="form-actions stack-actions">
                    <button type="button" class="btn btn-light theme-toggle" data-theme-toggle>🌙 Dark</button>
                    <button class="btn btn-primary" type="submit">Reset password</button>
                    <a class="btn btn-light" href="login.php">Back to login</a>
                </div>
            </form>
        </div>
    </div>
    <script src="../assets/js/theme.js"></script>
</body>
</html>
