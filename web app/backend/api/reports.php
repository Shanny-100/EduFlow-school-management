<?php
require_once __DIR__ . '/../includes/response.php';

requireApiAuth();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    sendJson(['error' => 'Method not allowed.'], 405);
}

try {
    sendJson(['data' => getReportSummary(), 'csrf_token' => csrfToken()]);
} catch (Throwable $e) {
    error_log('Reports API request failed: ' . $e->getMessage());
    sendJson(['error' => 'Report data could not be loaded.'], 500);
}