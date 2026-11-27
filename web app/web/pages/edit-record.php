<?php
require_once __DIR__ . '/../../backend/includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../../backend/includes/functions.php';

requireAuth();

$resource = $_GET['type'] ?? '';
$resourcePages = [
    'students' => 'students.php',
    'invoices' => 'invoices.php',
    'payments' => 'payments.php',
    'expenses' => 'expenses.php',
    'sponsors' => 'sponsors.php',
];
if (!is_string($resource) || !isset($resourcePages[$resource])) {
    http_response_code(404);
    exit('Record type not found.');
}
requirePageAccess($resourcePages[$resource]);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!is_int($id) || $id < 1) {
    http_response_code(400);
    exit('A valid record id is required.');
}

$formError = processPageCrud($resource, $resourcePages[$resource]);
$record = getRecord($resource, $id);
if ($record === null) {
    http_response_code(404);
    exit('Record not found.');
}

$relatedRecords = [];
if ($resource === 'students') {
    $relatedRecords['classes'] = getClasses();
} elseif ($resource === 'invoices' || $resource === 'payments') {
    $relatedRecords['students'] = getStudents();
    if ($resource === 'invoices') {
        $relatedRecords['terms'] = Database::fetchAll('SELECT term_id, academic_year, term_name FROM terms ORDER BY academic_year DESC, term_id DESC');
    } else {
        $relatedRecords['invoices'] = Database::fetchAll(
            'SELECT invoice_id, invoice_no, student_id FROM invoices ORDER BY invoice_id DESC'
        );
    }
} elseif ($resource === 'expenses') {
    $category = Database::fetchOne(
        'SELECT category_name, budget_amount FROM expense_categories WHERE category_id = :id',
        [':id' => (int) $record['category_id']]
    );
    if ($category === null) {
        throw new RuntimeException('The expense category could not be found.');
    }
    $record['category'] = $category['category_name'];
    $record['budget'] = $category['budget_amount'];
}

$titleMap = [
    'students' => 'Edit student',
    'invoices' => 'Edit invoice',
    'payments' => 'Edit payment',
    'expenses' => 'Edit expense',
    'sponsors' => 'Edit sponsor',
];
$title = $titleMap[$resource];
$returnPage = $resourcePages[$resource];
$escape = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduFlow | <?= $escape($title) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body data-theme="light">
    <div class="page-shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-mark">E</div>
                <span>EduFlow</span>
            </div>
            <?php renderUserSidebar($returnPage); ?>
        </aside>

        <main class="content">
            <header class="topbar">
                <div>
                    <p class="eyebrow">Record management</p>
                    <h1><?= $escape($title) ?></h1>
                </div>
                <div class="header-actions">
                    <a class="btn btn-light" href="<?= $escape($returnPage) ?>">Back to <?= $escape($resource) ?></a>
                </div>
            </header>

            <?php if ($formError !== null): ?>
                <div class="alert error"><?= $escape($formError) ?></div>
            <?php endif; ?>

            <section class="card">
                <form method="post" action="edit-record.php?type=<?= rawurlencode($resource) ?>&amp;id=<?= $id ?>" class="record-form">
                    <input type="hidden" name="csrf_token" value="<?= $escape(csrfToken()) ?>">
                    <input type="hidden" name="crud_action" value="update">
                    <input type="hidden" name="id" value="<?= $id ?>">

                    <?php if ($resource === 'students'): ?>
                        <div class="form-grid">
                            <label class="form-row">Admission number<input name="admission_no" maxlength="20" value="<?= $escape($record['admission_no']) ?>" required></label>
                            <label class="form-row">First name<input name="first_name" maxlength="50" value="<?= $escape($record['first_name']) ?>" required></label>
                            <label class="form-row">Last name<input name="last_name" maxlength="50" value="<?= $escape($record['last_name']) ?>" required></label>
                            <label class="form-row">Date of birth<input name="date_of_birth" type="date" value="<?= $escape($record['date_of_birth']) ?>" required></label>
                            <label class="form-row">Gender<select name="gender" required><?php foreach (['Male', 'Female'] as $gender): ?><option value="<?= $escape($gender) ?>" <?= $record['gender'] === $gender ? 'selected' : '' ?>><?= $escape($gender) ?></option><?php endforeach; ?></select></label>
                            <label class="form-row">Class<select name="class_id" required><?php foreach ($relatedRecords['classes'] as $class): ?><option value="<?= (int) $class['class_id'] ?>" <?= (int) $record['class_id'] === (int) $class['class_id'] ? 'selected' : '' ?>><?= $escape($class['class_name'] . ' (' . $class['school_level'] . ')') ?></option><?php endforeach; ?></select></label>
                            <label class="form-row">Status<select name="status" required><?php foreach (['Active', 'Transferred', 'Graduated', 'Withdrawn'] as $status): ?><option value="<?= $escape($status) ?>" <?= $record['status'] === $status ? 'selected' : '' ?>><?= $escape($status) ?></option><?php endforeach; ?></select></label>
                        </div>
                    <?php elseif ($resource === 'invoices'): ?>
                        <div class="form-grid">
                            <label class="form-row">Invoice number<input name="invoice_no" maxlength="25" value="<?= $escape($record['invoice_no']) ?>" required></label>
                            <label class="form-row">Student<select name="student_id" required><?php foreach ($relatedRecords['students'] as $student): ?><option value="<?= (int) $student['id'] ?>" <?= (int) $record['student_id'] === (int) $student['id'] ? 'selected' : '' ?>><?= $escape($student['name']) ?></option><?php endforeach; ?></select></label>
                            <label class="form-row">Term<select name="term_id" required><?php foreach ($relatedRecords['terms'] as $term): ?><option value="<?= (int) $term['term_id'] ?>" <?= (int) $record['term_id'] === (int) $term['term_id'] ? 'selected' : '' ?>><?= $escape($term['academic_year'] . ' - ' . $term['term_name']) ?></option><?php endforeach; ?></select></label>
                            <label class="form-row">Invoice date<input name="invoice_date" type="date" value="<?= $escape($record['invoice_date']) ?>" required></label>
                            <label class="form-row">Due date<input name="due_date" type="date" value="<?= $escape($record['due_date']) ?>" required></label>
                            <label class="form-row">Brought forward<input name="brought_forward" type="number" min="0" step="0.01" value="<?= $escape($record['brought_forward']) ?>" required></label>
                            <label class="form-row">Total amount<input name="total_amount" type="number" min="0.01" step="0.01" value="<?= $escape($record['total_amount']) ?>" required></label>
                            <label class="form-row">Status<select name="status" required><?php foreach (['Unpaid', 'Part Paid', 'Paid', 'Cancelled'] as $status): ?><option value="<?= $escape($status) ?>" <?= $record['status'] === $status ? 'selected' : '' ?>><?= $escape($status) ?></option><?php endforeach; ?></select></label>
                        </div>
                    <?php elseif ($resource === 'payments'): ?>
                        <div class="form-grid">
                            <label class="form-row">Student<select name="student_id" required><?php foreach ($relatedRecords['students'] as $student): ?><option value="<?= (int) $student['id'] ?>" <?= (int) $record['student_id'] === (int) $student['id'] ? 'selected' : '' ?>><?= $escape($student['name']) ?></option><?php endforeach; ?></select></label>
                            <label class="form-row">Invoice<select name="invoice_id"><option value="">No invoice linked</option><?php foreach ($relatedRecords['invoices'] as $invoice): ?><option value="<?= (int) $invoice['invoice_id'] ?>" data-student-id="<?= (int) $invoice['student_id'] ?>" <?= (int) $record['invoice_id'] === (int) $invoice['invoice_id'] ? 'selected' : '' ?>><?= $escape($invoice['invoice_no']) ?></option><?php endforeach; ?></select></label>
                            <label class="form-row">Method<select name="method" required><?php foreach (['Cash', 'Bank Deposit', 'Cheque', 'Mobile Money', 'Bursary'] as $method): ?><option value="<?= $escape($method) ?>" <?= $record['method'] === $method ? 'selected' : '' ?>><?= $escape($method) ?></option><?php endforeach; ?></select></label>
                            <label class="form-row">Amount<input name="amount" type="number" min="0.01" step="0.01" value="<?= $escape($record['amount']) ?>" required></label>
                            <label class="form-row">Payment date<input name="payment_date" type="date" value="<?= $escape($record['payment_date']) ?>" required></label>
                            <label class="form-row">Reference number<input name="reference_no" maxlength="50" value="<?= $escape($record['reference_no'] ?? '') ?>"></label>
                            <label class="form-row">Payer name<input name="payer_name" maxlength="100" value="<?= $escape($record['payer_name'] ?? '') ?>"></label>
                        </div>
                    <?php elseif ($resource === 'expenses'): ?>
                        <div class="form-grid">
                            <label class="form-row">Category<input name="category" maxlength="60" value="<?= $escape($record['category']) ?>" required></label>
                            <label class="form-row">Budget<input name="budget" type="number" min="0" step="0.01" value="<?= $escape($record['budget']) ?>" required></label>
                            <label class="form-row">Spent<input name="spent" type="number" min="0" step="0.01" value="<?= $escape($record['amount']) ?>" required></label>
                        </div>
                        <p class="muted">Remaining budget is calculated automatically.</p>
                    <?php elseif ($resource === 'sponsors'): ?>
                        <div class="form-grid">
                            <label class="form-row">Sponsor name<input name="sponsor_name" maxlength="100" value="<?= $escape($record['sponsor_name']) ?>" required></label>
                            <label class="form-row">Contact person<input name="contact_person" maxlength="100" value="<?= $escape($record['contact_person'] ?? '') ?>"></label>
                            <label class="form-row">Phone<input name="phone" type="tel" maxlength="20" value="<?= $escape($record['phone'] ?? '') ?>"></label>
                            <label class="form-row">Email<input name="email" type="email" maxlength="100" value="<?= $escape($record['email'] ?? '') ?>"></label>
                            <label class="form-row">Agreement details<textarea name="agreement_details" maxlength="255" rows="3"><?= $escape($record['agreement_details'] ?? '') ?></textarea></label>
                        </div>
                    <?php endif; ?>

                    <div class="form-actions">
                        <button class="btn btn-primary" type="submit">Save changes</button>
                        <a class="btn btn-light" href="<?= $escape($returnPage) ?>">Cancel</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
