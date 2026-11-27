<?php
require_once __DIR__ . '/../includes/response.php';

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method === 'GET' && ($_GET['action'] ?? '') === 'csrf') {
        sendJson(['csrf_token' => csrfToken()]);
    }

    if ($method !== 'POST') {
        header('Allow: GET, POST');
        sendJson(['error' => 'Method not allowed.'], 405);
    }

    $input = apiInput();
    requireApiCsrf($input);
    $action = $input['action'] ?? 'login';

    if ($action === 'logout') {
        requireApiAuth();
        logoutUser();
        sendJson(['message' => 'Logged out.']);
    }

    if ($action !== 'login') {
        throw new InvalidArgumentException('Invalid authentication action.');
    }

    $result = loginUser($input['email'] ?? '', $input['password'] ?? '', $input['role'] ?? '');
    if (!$result['success']) {
        sendJson(['error' => $result['message']], 401);
    }

    sendJson(['message' => $result['message'], 'user' => currentUser(), 'csrf_token' => csrfToken()]);
} catch (InvalidArgumentException $e) {
    sendJson(['error' => $e->getMessage()], 422);
} catch (Throwable $e) {
    error_log('Authentication API failed: ' . $e->getMessage());
    sendJson(['error' => 'Authentication could not be completed.'], 500);
}