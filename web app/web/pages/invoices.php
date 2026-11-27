<?php
require_once __DIR__ . '/../../backend/includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../../backend/includes/functions.php';

requireAuth();
requirePageAccess('invoices.php');

$formError = processPageCrud('invoices', 'invoices.php');
$message = $formError;
if ($formError === null) {
    $message = consumeFlashMessage();
}
$loadError = null;
$invoices = loadPageRecords('getInvoices', $loadError);
$students = loadPageRecords('getStudents', $loadError);
$terms = loadPageRecords(
    static fn (): array => Database::fetchAll(
        'SELECT term_id, academic_year, term_name
         FROM terms ORDER BY academic_year DESC, term_id DESC'
    ),
    $loadError
);
$message = $message !== '' ? $message : (string) $loadError;
$messageType = $formError !== null || $loadError !== null ? 'error' : 'success';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduFlow | Invoices</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/crud.js" defer></script>
</head>
<body data-theme="light">
    <div class="page-shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-mark">E</div>
                <span>EduFlow</span>
            </div>

            <?php renderUserSidebar('invoices.php'); ?>
        </aside>

        <main class="content" data-api-resource="invoices">
            <header class="topbar">
                <div>
                    <p class="eyebrow">Billing overview</p>
                    <h1>Invoices</h1>
                </div>
                <div class="header-actions">
                    <a class="btn btn-primary" href="#add-invoice">Create invoice</a>
                </div>
            </header>

            <?php if ($message !== ''): ?>
                <div class="alert <?= $messageType ?>"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <section class="card" id="add-invoice">
                <div class="panel-header"><h2>Create invoice</h2></div>
                <form method="post" action="invoices.php" class="record-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="crud_action" value="create">
                    <div class="form-grid">
                        <label class="form-row">Invoice number<input name="invoice_no" maxlength="25" required></label>
                        <label class="form-row">Student<select name="student_id" required><option value="">Choose a student</option><?php foreach ($students as $student): ?><option value="<?= (int) $student['id'] ?>"><?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></label>
                        <label class="form-row">Term<select name="term_id" required><option value="">Choose a term</option><?php foreach ($terms as $term): ?><option value="<?= (int) $term['term_id'] ?>"><?= htmlspecialchars($term['academic_year'] . ' - ' . $term['term_name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></label>
                        <label class="form-row">Invoice date<input name="invoice_date" type="date" value="<?= date('Y-m-d') ?>" required></label>
                        <label class="form-row">Due date<input name="due_date" type="date" value="<?= date('Y-m-d', strtotime('+30 days')) ?>" required></label>
                        <label class="form-row">Brought forward<input name="brought_forward" type="number" min="0" step="0.01" value="0.00" required></label>
                        <label class="form-row">Total amount<input name="total_amount" type="number" min="0.01" step="0.01" required></label>
                        <label class="form-row">Status<select name="status" required><option>Unpaid</option><option>Part Paid</option><option>Paid</option><option>Cancelled</option></select></label>
                    </div>
                    <button class="btn btn-primary" type="submit">Save invoice</button>
                </form>
            </section>

            <section class="card">
                <div class="panel-header">
                    <h2>Invoice list</h2>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Invoice #</th>
                                <th>Student</th>
                                <th>Term</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($invoices as $invoice): ?>
                                <tr>
                                    <td><?= htmlspecialchars($invoice['invoice_no'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($invoice['student'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($invoice['term'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>$<?= number_format((float) $invoice['amount'], 2) ?></td>
                                    <td><span class="badge <?= strtolower(htmlspecialchars($invoice['status'], ENT_QUOTES, 'UTF-8')) ?>"><?= htmlspecialchars($invoice['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td class="record-actions">
                                        <a class="btn btn-light" href="edit-record.php?type=invoices&amp;id=<?= (int) $invoice['id'] ?>">Edit</a>
                                        <form method="post" action="invoices.php" onsubmit="return confirm('Delete this invoice?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="crud_action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int) $invoice['id'] ?>">
                                            <button class="btn btn-danger" type="submit">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if ($invoices === []): ?>
                                <tr><td colspan="6" class="muted">No invoice records found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
