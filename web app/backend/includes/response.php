<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

function sendJson(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

function apiInput(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return $_POST;
    }

    $input = json_decode($raw, true);
    if (!is_array($input)) {
        throw new InvalidArgumentException('Request body must be a JSON object.');
    }

    return $input;
}

function requireApiAuth(): void
{
    if (currentUser() === null) {
        sendJson(['error' => 'Authentication required.'], 401);
    }
}

function requireApiCsrf(array $input): void
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($input['csrf_token'] ?? null);
    if (!verifyCsrfToken(is_string($token) ? $token : null)) {
        sendJson(['error' => 'Invalid or missing CSRF token.'], 403);
    }
}

function handleCrudApi(string $resource): void
{
    requireApiAuth();

    try {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $user = currentUser();
        if ($resource === 'audit_log') {
            if ($method !== 'GET' || !in_array($user['role'], ['Administrator', 'Auditor'], true)) {
                sendJson(['error' => 'You are not allowed to access this resource.'], 403);
            }
        } elseif (in_array($resource, [
            'classes', 'sponsors', 'fee_structures', 'discounts', 'bank_accounts',
            'expense_categories', 'fee_items', 'invoice_lines', 'student_sponsorships',
            'terms', 'users',
        ], true) && $user['role'] !== 'Administrator') {
            sendJson(['error' => 'Administrator access is required for this resource.'], 403);
        }

        if ($method === 'GET') {
            $id = null;
            if (isset($_GET['id'])) {
                $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
                if (!is_int($id) || $id < 1) {
                    throw new InvalidArgumentException('A valid record id is required.');
                }
            }
            $data = $id ? getRecord($resource, $id) : match ($resource) {
                'students' => getStudents(),
                'classes' => getClasses(),
                'sponsors' => getSponsors(),
                'fee_structures' => getFeeStructures(),
                'discounts' => getDiscounts(),
                'bank_accounts' => getBankAccounts(),
                'expense_categories' => getExpenseCategories(),
                'fee_items' => getFeeItems(),
                'invoice_lines' => getInvoiceLines(),
                'student_sponsorships' => getStudentSponsorships(),
                'terms' => getTerms(),
                'users' => getManagedUsers(),
                'audit_log' => getAuditLogs(),
                'invoices' => getInvoices(),
                'payments' => getPayments(),
                'expenses' => getExpenses(),
                default => throw new InvalidArgumentException('Invalid record type.'),
            };
            if ($id && $data === null) {
                sendJson(['error' => 'Record not found.'], 404);
            }
            sendJson(['data' => $data, 'csrf_token' => csrfToken()]);
        }

        if (!in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            header('Allow: GET, POST, PUT, PATCH, DELETE');
            sendJson(['error' => 'Method not allowed.'], 405);
        }

        $input = apiInput();
        requireApiCsrf($input);
        if ($resource === 'audit_log') {
            throw new InvalidArgumentException('Audit log entries are read-only.');
        }
        $idValue = $input['id'] ?? filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $id = $idValue === null ? null : filter_var($idValue, FILTER_VALIDATE_INT);

        if ($method === 'POST') {
            saveResource($resource, $input);
            sendJson(['message' => 'Record created.'], 201);
        }

        if (!is_int($id) || $id < 1) {
            throw new InvalidArgumentException('A valid record id is required.');
        }

        if ($method === 'DELETE') {
            deleteRecord($resource, $id);
            sendJson(['message' => 'Record deleted.']);
        }

        saveResource($resource, $input, $id);
        sendJson(['message' => 'Record updated.']);
    } catch (InvalidArgumentException $e) {
        sendJson(['error' => $e->getMessage()], 422);
    } catch (Throwable $e) {
        error_log("API {$resource} request failed: " . $e->getMessage());
        sendJson(['error' => 'The request could not be completed.'], 500);
    }
}