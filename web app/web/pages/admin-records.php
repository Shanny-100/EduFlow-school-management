<?php
require_once __DIR__ . '/../../backend/includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../../backend/includes/functions.php';

requireAuth();
requirePageAccess('admin-records.php');

$definitions = [
    'classes' => [
        'title' => 'Classes',
        'loader' => 'getClasses',
        'columns' => ['class_name' => 'Class', 'stream' => 'Stream', 'school_level' => 'Level', 'class_teacher' => 'Class teacher', 'capacity' => 'Capacity'],
        'fields' => [
            ['name' => 'class_name', 'label' => 'Class name', 'type' => 'text', 'required' => true, 'maxlength' => 30],
            ['name' => 'stream', 'label' => 'Stream', 'type' => 'text', 'maxlength' => 20],
            ['name' => 'school_level', 'label' => 'School level', 'type' => 'select', 'required' => true, 'choices' => ['Nursery', 'Primary', 'Secondary']],
            ['name' => 'class_teacher', 'label' => 'Class teacher', 'type' => 'text', 'maxlength' => 100],
            ['name' => 'capacity', 'label' => 'Capacity', 'type' => 'number', 'min' => 1, 'step' => 1],
        ],
    ],
    'discounts' => [
        'title' => 'Discounts',
        'loader' => 'getDiscounts',
        'columns' => ['student_name' => 'Student', 'academic_year' => 'Academic year', 'term_name' => 'Term', 'discount_type' => 'Type', 'amount' => 'Amount', 'percentage' => 'Percentage', 'approved_by_name' => 'Approved by'],
        'fields' => [
            ['name' => 'student_id', 'label' => 'Student', 'type' => 'lookup', 'lookup' => 'students', 'required' => true],
            ['name' => 'term_id', 'label' => 'Term', 'type' => 'lookup', 'lookup' => 'terms', 'required' => true],
            ['name' => 'discount_type', 'label' => 'Discount type', 'type' => 'select', 'required' => true, 'choices' => ['Sibling', 'Staff Child', 'Bursary', 'Scholarship', 'Management']],
            ['name' => 'amount', 'label' => 'Amount (leave blank for percentage)', 'type' => 'number', 'min' => 0.01, 'step' => 0.01],
            ['name' => 'percentage', 'label' => 'Percentage (leave blank for amount)', 'type' => 'number', 'min' => 0.01, 'max' => 100, 'step' => 0.01],
        ],
    ],
    'expense_categories' => [
        'title' => 'Expense categories',
        'loader' => 'getExpenseCategories',
        'columns' => ['category_name' => 'Category', 'budget_amount' => 'Budget', 'expense_count' => 'Linked expenses'],
        'fields' => [
            ['name' => 'category_name', 'label' => 'Category name', 'type' => 'text', 'required' => true, 'maxlength' => 60],
            ['name' => 'budget_amount', 'label' => 'Budget (optional)', 'type' => 'number', 'min' => 0, 'step' => 0.01],
        ],
    ],
    'fee_items' => [
        'title' => 'Fee items',
        'loader' => 'getFeeItems',
        'columns' => ['item_name' => 'Item', 'item_type' => 'Type', 'is_recurring' => 'Recurring', 'description' => 'Description'],
        'fields' => [
            ['name' => 'item_name', 'label' => 'Item name', 'type' => 'text', 'required' => true, 'maxlength' => 60],
            ['name' => 'item_type', 'label' => 'Item type', 'type' => 'select', 'required' => true, 'choices' => ['Mandatory', 'Optional']],
            ['name' => 'is_recurring', 'label' => 'Recurring', 'type' => 'select', 'required' => true, 'choices' => ['1' => 'Yes', '0' => 'No']],
            ['name' => 'description', 'label' => 'Description', 'type' => 'text', 'maxlength' => 200],
        ],
    ],
    'fee_structures' => [
        'title' => 'Fee structures',
        'loader' => 'getFeeStructures',
        'columns' => ['class_name' => 'Class', 'academic_year' => 'Academic year', 'term_name' => 'Term', 'item_name' => 'Fee item', 'amount' => 'Amount', 'boarding_status' => 'Boarding'],
        'fields' => [
            ['name' => 'class_id', 'label' => 'Class', 'type' => 'lookup', 'lookup' => 'classes', 'required' => true],
            ['name' => 'term_id', 'label' => 'Term', 'type' => 'lookup', 'lookup' => 'terms', 'required' => true],
            ['name' => 'item_id', 'label' => 'Fee item', 'type' => 'lookup', 'lookup' => 'fee_items', 'required' => true],
            ['name' => 'amount', 'label' => 'Amount', 'type' => 'number', 'required' => true, 'min' => 0.01, 'step' => 0.01],
            ['name' => 'boarding_status', 'label' => 'Boarding status', 'type' => 'select', 'required' => true, 'choices' => ['Day', 'Boarding', 'All']],
        ],
    ],
    'invoice_lines' => [
        'title' => 'Invoice lines',
        'loader' => 'getInvoiceLines',
        'columns' => ['invoice_no' => 'Invoice', 'item_name' => 'Fee item', 'amount' => 'Amount', 'remarks' => 'Remarks'],
        'fields' => [
            ['name' => 'invoice_id', 'label' => 'Invoice', 'type' => 'lookup', 'lookup' => 'invoices', 'required' => true],
            ['name' => 'item_id', 'label' => 'Fee item', 'type' => 'lookup', 'lookup' => 'fee_items', 'required' => true],
            ['name' => 'amount', 'label' => 'Amount', 'type' => 'number', 'required' => true, 'min' => 0.01, 'step' => 0.01],
            ['name' => 'remarks', 'label' => 'Remarks', 'type' => 'text', 'maxlength' => 150],
        ],
    ],
    'student_sponsorships' => [
        'title' => 'Student sponsorships',
        'loader' => 'getStudentSponsorships',
        'columns' => ['student_name' => 'Student', 'sponsor_name' => 'Sponsor', 'percentage_covered' => 'Coverage %', 'start_term' => 'Start term', 'end_term' => 'End term'],
        'fields' => [
            ['name' => 'student_id', 'label' => 'Student', 'type' => 'lookup', 'lookup' => 'students', 'required' => true],
            ['name' => 'sponsor_id', 'label' => 'Sponsor', 'type' => 'lookup', 'lookup' => 'sponsors', 'required' => true],
            ['name' => 'percentage_covered', 'label' => 'Coverage percentage', 'type' => 'number', 'required' => true, 'min' => 0.01, 'max' => 100, 'step' => 0.01],
            ['name' => 'start_term_id', 'label' => 'Start term (optional)', 'type' => 'lookup', 'lookup' => 'terms', 'optional' => true],
            ['name' => 'end_term_id', 'label' => 'End term (optional)', 'type' => 'lookup', 'lookup' => 'terms', 'optional' => true],
        ],
    ],
    'terms' => [
        'title' => 'Academic terms',
        'loader' => 'getTerms',
        'columns' => ['academic_year' => 'Academic year', 'term_name' => 'Term', 'start_date' => 'Start date', 'end_date' => 'End date', 'is_current' => 'Current'],
        'fields' => [
            ['name' => 'academic_year', 'label' => 'Academic year (YYYY-YYYY)', 'type' => 'text', 'required' => true, 'maxlength' => 9],
            ['name' => 'term_name', 'label' => 'Term', 'type' => 'select', 'required' => true, 'choices' => ['Term 1', 'Term 2', 'Term 3']],
            ['name' => 'start_date', 'label' => 'Start date', 'type' => 'date', 'required' => true],
            ['name' => 'end_date', 'label' => 'End date', 'type' => 'date', 'required' => true],
            ['name' => 'is_current', 'label' => 'Current term', 'type' => 'select', 'required' => true, 'choices' => ['1' => 'Yes', '0' => 'No']],
        ],
    ],
    'bank_accounts' => [
        'title' => 'Bank accounts',
        'loader' => 'getBankAccounts',
        'columns' => ['bank_name' => 'Bank', 'account_name' => 'Account name', 'account_number' => 'Account number', 'purpose' => 'Purpose', 'current_balance' => 'Balance'],
        'fields' => [
            ['name' => 'bank_name', 'label' => 'Bank name', 'type' => 'text', 'required' => true, 'maxlength' => 80],
            ['name' => 'account_name', 'label' => 'Account name', 'type' => 'text', 'required' => true, 'maxlength' => 100],
            ['name' => 'account_number', 'label' => 'Account number', 'type' => 'text', 'required' => true, 'maxlength' => 40],
            ['name' => 'purpose', 'label' => 'Purpose', 'type' => 'text', 'maxlength' => 80],
            ['name' => 'current_balance', 'label' => 'Current balance', 'type' => 'number', 'required' => true, 'min' => 0, 'step' => 0.01],
        ],
    ],
    'users' => [
        'title' => 'User accounts',
        'loader' => 'getManagedUsers',
        'columns' => ['username' => 'Username', 'full_name' => 'Name', 'email' => 'Email', 'role' => 'Role', 'is_active' => 'Active', 'last_login' => 'Last login'],
        'fields' => [
            ['name' => 'username', 'label' => 'Username', 'type' => 'text', 'required' => true, 'maxlength' => 50],
            ['name' => 'full_name', 'label' => 'Full name', 'type' => 'text', 'required' => true, 'maxlength' => 100],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true, 'maxlength' => 256],
            ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'required' => true, 'choices' => availableUserRoles()],
            ['name' => 'linked_id', 'label' => 'Linked record ID (optional)', 'type' => 'number', 'min' => 1, 'step' => 1],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'select', 'required' => true, 'choices' => ['1' => 'Yes', '0' => 'No']],
            ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'required_on_create' => true, 'minlength' => 8, 'help' => 'For edits, leave blank to keep the current password.'],
        ],
    ],
    'audit_log' => [
        'title' => 'Audit log',
        'loader' => 'getAuditLogs',
        'columns' => ['action_time' => 'Date/time', 'user_name' => 'User', 'action' => 'Action', 'table_affected' => 'Table', 'record_id' => 'Record ID', 'details' => 'Details'],
        'read_only' => true,
    ],
];

$resourceRoutes = [
    'classes' => 'classes.php',
    'discounts' => 'discounts.php',
    'expense_categories' => 'expense-categories.php',
    'fee_items' => 'fee-items.php',
    'fee_structures' => 'fee-structures.php',
    'invoice_lines' => 'invoice-lines.php',
    'student_sponsorships' => 'student-sponsorships.php',
    'terms' => 'terms.php',
    'bank_accounts' => 'bank-accounts.php',
    'users' => 'users.php',
    'audit_log' => 'audit-log.php',
];
$resource = $adminRecordResource ?? ($_GET['resource'] ?? 'classes');
if (!is_string($resource) || !isset($definitions[$resource])) {
    http_response_code(404);
    exit('Database record page not found.');
}
$user = currentUser();
if ($user['role'] === 'Auditor' && $resource !== 'audit_log') {
    header('Location: reports.php');
    exit;
}

$definition = $definitions[$resource];
$returnPage = $resourceRoutes[$resource];
$isReadOnly = !empty($definition['read_only']);
$formError = null;
if ($isReadOnly && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    http_response_code(405);
    exit('This database record page is read-only.');
}
if (!$isReadOnly) {
    $formError = processPageCrud($resource, $returnPage);
}
$message = $formError;
if ($formError === null) {
    $message = consumeFlashMessage();
}

$loaders = [
    'getClasses' => 'getClasses',
    'getDiscounts' => 'getDiscounts',
    'getExpenseCategories' => 'getExpenseCategories',
    'getFeeItems' => 'getFeeItems',
    'getFeeStructures' => 'getFeeStructures',
    'getInvoiceLines' => 'getInvoiceLines',
    'getStudentSponsorships' => 'getStudentSponsorships',
    'getTerms' => 'getTerms',
    'getBankAccounts' => 'getBankAccounts',
    'getManagedUsers' => 'getManagedUsers',
    'getAuditLogs' => 'getAuditLogs',
];
$loadError = null;
$rows = loadPageRecords($loaders[$definition['loader']], $loadError);
if ($message === '') {
    $message = (string) $loadError;
}
$lookups = [];
if (!$isReadOnly) {
    try {
        foreach ($definition['fields'] as $field) {
            if (($field['type'] ?? '') !== 'lookup' || isset($lookups[$field['lookup']])) {
                continue;
            }
            $lookups[$field['lookup']] = match ($field['lookup']) {
                'classes' => array_map(static fn (array $row): array => [
                    'id' => $row['class_id'],
                    'label' => $row['class_name'] . ' (' . $row['school_level'] . ')'
                        . ($row['stream'] ? ' - ' . $row['stream'] : ''),
                ], getClasses()),
                'students' => array_map(static fn (array $row): array => ['id' => $row['id'], 'label' => $row['name']], getStudents()),
                'sponsors' => array_map(static fn (array $row): array => ['id' => $row['id'], 'label' => $row['sponsor_name']], getSponsors()),
                'terms' => array_map(
                    static fn (array $row): array => ['id' => $row['term_id'], 'label' => $row['academic_year'] . ' - ' . $row['term_name']],
                    Database::fetchAll('SELECT term_id, academic_year, term_name FROM terms ORDER BY academic_year DESC, term_id DESC')
                ),
                'fee_items' => array_map(static fn (array $row): array => ['id' => $row['id'], 'label' => $row['item_name']], getFeeItems()),
                'invoices' => array_map(
                    static fn (array $row): array => ['id' => $row['invoice_id'], 'label' => $row['invoice_no'] . ' - ' . $row['student_name']],
                    Database::fetchAll(
                        'SELECT i.invoice_id, i.invoice_no, CONCAT(s.first_name, " ", s.last_name) AS student_name
                         FROM invoices i INNER JOIN students s ON s.student_id = i.student_id ORDER BY i.invoice_id DESC'
                    )
                ),
                default => [],
            };
        }
    } catch (Throwable $e) {
        error_log('Unable to load admin record options: ' . $e->getMessage());
        $loadError = 'Related records could not be loaded. Check the database connection and schema.';
    }
}
if ($message === '' && $loadError !== null) {
    $message = $loadError;
}
$messageType = $formError !== null || $loadError !== null ? 'error' : 'success';

$editId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$editRecord = null;
if ($editId !== null && $editId !== false) {
    if ($isReadOnly || $editId < 1) {
        http_response_code(400);
        exit('A valid editable record id is required.');
    }
    $editRecord = getRecord($resource, $editId);
    if ($editRecord === null) {
        http_response_code(404);
        exit('Record not found.');
    }
    if ($resource === 'users') {
        unset($editRecord['password_hash']);
    }
}

$escape = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$renderForm = static function (array $fields, ?array $record, bool $isEdit, string $csrfToken, callable $escape): void {
    ?>
    <form method="post" class="record-form">
        <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
        <input type="hidden" name="crud_action" value="<?= $isEdit ? 'update' : 'create' ?>">
        <?php if ($isEdit && $record !== null): ?><input type="hidden" name="id" value="<?= (int) ($record['id'] ?? $record['class_id'] ?? $record['term_id'] ?? $record['account_id'] ?? $record['item_id'] ?? $record['category_id'] ?? $record['structure_id'] ?? $record['discount_id'] ?? $record['line_id'] ?? $record['sponsorship_id'] ?? $record['user_id'] ?? 0) ?>"><?php endif; ?>
        <div class="form-grid">
            <?php foreach ($fields as $field):
                $name = $field['name'];
                $type = $field['type'];
                $value = $record[$name] ?? '';
                $required = !empty($field['required']) || (!$isEdit && !empty($field['required_on_create']));
                ?>
                <label class="form-row">
                    <?= $escape($field['label']) ?>
                    <?php if ($type === 'select' || $type === 'lookup'): ?>
                        <select name="<?= $escape($name) ?>" <?= $required ? 'required' : '' ?>>
                            <?php if (!empty($field['optional']) || !$required): ?>
                                <option value="" <?= (string) $value === '' ? 'selected' : '' ?>>Not specified</option>
                            <?php else: ?>
                                <option value="" disabled <?= (string) $value === '' ? 'selected' : '' ?>>Choose <?= $escape(strtolower($field['label'])) ?></option>
                            <?php endif; ?>
                            <?php
                            $options = $type === 'lookup' ? ($GLOBALS['lookups'][$field['lookup']] ?? []) : ($field['choices'] ?? []);
                            foreach ($options as $optionValue => $optionLabel):
                                if ($type === 'lookup') {
                                    $optionValue = $optionLabel['id'];
                                    $optionLabel = $optionLabel['label'];
                                } elseif (array_is_list($options)) {
                                    $optionValue = $optionLabel;
                                }
                                ?>
                                <option value="<?= $escape($optionValue) ?>" <?= (string) $value === (string) $optionValue ? 'selected' : '' ?>><?= $escape($optionLabel) ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <input
                            name="<?= $escape($name) ?>"
                            type="<?= $escape($type) ?>"
                            value="<?= $type === 'password' ? '' : $escape($value) ?>"
                            <?= $required ? 'required' : '' ?>
                            <?= isset($field['maxlength']) ? 'maxlength="' . (int) $field['maxlength'] . '"' : '' ?>
                            <?= isset($field['minlength']) ? 'minlength="' . (int) $field['minlength'] . '"' : '' ?>
                            <?= isset($field['min']) ? 'min="' . $escape($field['min']) . '"' : '' ?>
                            <?= isset($field['max']) ? 'max="' . $escape($field['max']) . '"' : '' ?>
                            <?= isset($field['step']) ? 'step="' . $escape($field['step']) . '"' : '' ?>>
                    <?php endif; ?>
                    <?php if (!empty($field['help'])): ?><small class="muted"><?= $escape($field['help']) ?></small><?php endif; ?>
                </label>
            <?php endforeach; ?>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Save changes' : 'Save record' ?></button>
            <?php if ($isEdit): ?><a class="btn btn-light" href="<?= $escape($GLOBALS['returnPage']) ?>">Cancel</a><?php endif; ?>
        </div>
    </form>
    <?php
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduFlow | <?= $escape($definition['title']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body data-theme="light">
    <div class="page-shell">
        <aside class="sidebar">
            <div class="brand"><div class="brand-mark">E</div><span>EduFlow</span></div>
            <?php renderUserSidebar($resourceRoutes[$resource]); ?>
        </aside>
        <main class="content">
            <header class="topbar">
                <div><p class="eyebrow">Database management</p><h1><?= $escape($definition['title']) ?></h1></div>
            </header>

            <section class="card">
                <div class="panel-header"><h2>Database sections</h2></div>
                <nav class="nav-links" aria-label="Database sections">
                    <?php foreach ($definitions as $key => $item): ?>
                        <?php if ($user['role'] === 'Auditor' && $key !== 'audit_log') { continue; } ?>
                        <a class="nav-link<?= $key === $resource ? ' active' : '' ?>" href="<?= $escape($resourceRoutes[$key]) ?>"><?= $escape($item['title']) ?></a>
                    <?php endforeach; ?>
                </nav>
            </section>

            <?php if ($message !== ''): ?>
                <div class="alert <?= $messageType ?>"><?= $escape($message) ?></div>
            <?php endif; ?>

            <?php if (!$isReadOnly): ?>
                <section class="card">
                    <div class="panel-header"><h2><?= $editRecord !== null ? 'Edit record' : 'Add ' . strtolower($definition['title']) ?></h2></div>
                    <?php $renderForm($definition['fields'], $editRecord, $editRecord !== null, csrfToken(), $escape); ?>
                </section>
            <?php endif; ?>

            <section class="card">
                <div class="panel-header"><h2><?= $escape($definition['title']) ?> records</h2><span class="muted"><?= count($rows) ?> records</span></div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><?php foreach ($definition['columns'] as $label): ?><th><?= $escape($label) ?></th><?php endforeach; ?><?php if (!$isReadOnly): ?><th>Actions</th><?php endif; ?></tr></thead>
                        <tbody>
                            <?php foreach ($rows as $row): ?>
                                <tr>
                                    <?php foreach ($definition['columns'] as $key => $label):
                                        $value = $row[$key] ?? '';
                                        if ($key === 'is_current' || $key === 'is_active' || $key === 'is_recurring') {
                                            $value = (int) $value === 1 ? 'Yes' : 'No';
                                        } elseif (in_array($key, ['amount', 'budget_amount', 'current_balance'], true) && $value !== '') {
                                            $value = number_format((float) $value, 2);
                                        } elseif ($key === 'percentage' || $key === 'percentage_covered') {
                                            $value = $value === '' ? '—' : number_format((float) $value, 2) . '%';
                                        } elseif ($value === null || $value === '') {
                                            $value = '—';
                                        }
                                        ?>
                                        <td><?= $escape($value) ?></td>
                                    <?php endforeach; ?>
                                    <?php if (!$isReadOnly): ?>
                                        <?php
                                        $recordId = $row['id'] ?? $row['class_id'] ?? $row['term_id'] ?? $row['account_id'] ?? $row['item_id'] ?? $row['category_id'] ?? $row['structure_id'] ?? $row['discount_id'] ?? $row['line_id'] ?? $row['sponsorship_id'] ?? $row['user_id'] ?? 0;
                                        ?>
                                        <td class="record-actions">
                                            <a class="btn btn-light" href="<?= $escape($resourceRoutes[$resource]) ?>?id=<?= (int) $recordId ?>">Edit</a>
                                            <form method="post" action="<?= $escape($returnPage) ?>" onsubmit="return confirm('Delete this record? Linked records may prevent deletion.');">
                                                <input type="hidden" name="csrf_token" value="<?= $escape(csrfToken()) ?>">
                                                <input type="hidden" name="crud_action" value="delete">
                                                <input type="hidden" name="id" value="<?= (int) $recordId ?>">
                                                <button class="btn btn-danger" type="submit">Delete</button>
                                            </form>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                            <?php if ($rows === []): ?><tr><td colspan="<?= count($definition['columns']) + ($isReadOnly ? 0 : 1) ?>" class="muted">No records found.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
