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
        try {
            $result = loginUser($_POST['email'] ?? '', $_POST['password'] ?? '', $_POST['role'] ?? '');
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'error';

            if ($result['success']) {
                $user = currentUser();
                if ($user !== null) {
                    header('Location: ' . dashboardPageForRole($user['role']));
                    exit;
                }

                throw new RuntimeException('Login succeeded without a valid user session.');
            }
        } catch (Throwable $e) {
            error_log('Login request failed: ' . $e->getMessage());
            $message = 'Login is currently unavailable. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduFlow | Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-body" data-theme="light">
    <div class="login-panel login-panel-single">
        <div class="login-form-wrap">
            <form class="login-form" action="login.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                <p class="eyebrow">Welcome back</p>
                <h3>Sign in</h3>

                <?php if ($message !== ''): ?>
                    <div class="alert <?= htmlspecialchars($messageType) ?>"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>

                <div class="form-row">
                    <label for="role">Role</label>
                    <select id="role" name="role" required autocomplete="off">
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

                <div class="form-row">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Enter your password" required autocomplete="current-password">
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-light theme-toggle" data-theme-toggle>🌙 Dark</button>
                    <button class="btn btn-primary" type="submit">Login</button>
                    <a class="btn btn-light" href="forgot-password.php">Forgot password</a>
                </div>
                <a class="btn btn-home login-home-link" href="../index.php">Back to home</a>
            </form>
        </div>
    </div>
    <script src="../assets/js/theme.js"></script>
</body>
</html>
