<?php
require_once __DIR__ . '/../../backend/includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../../backend/includes/functions.php';

requireAuth();
requirePageAccess('payments.php');

$formError = processPageCrud('payments', 'payments.php');
$message = $formError;
if ($formError === null) {
    $message = consumeFlashMessage();
}
$loadError = null;
$payments = loadPageRecords('getPayments', $loadError);
$students = loadPageRecords('getStudents', $loadError);
$invoices = loadPageRecords('getInvoices', $loadError);
$summary = loadPageRecords('getReportSummary', $loadError);
$message = $message !== '' ? $message : (string) $loadError;
$messageType = $formError !== null || $loadError !== null ? 'error' : 'success';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduFlow | Payments</title>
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

            <?php renderUserSidebar('payments.php'); ?>
        </aside>

        <main class="content" data-api-resource="payments">
            <header class="topbar">
                <div>
                    <p class="eyebrow">Cash flow</p>
                    <h1>Payments</h1>
                </div>
                <div class="header-actions">
                    <a class="btn btn-primary" href="#add-payment">Record payment</a>
                </div>
            </header>

            <?php if ($message !== ''): ?>
                <div class="alert <?= $messageType ?>"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <section class="card" id="add-payment">
                <div class="panel-header"><h2>Record payment</h2></div>
                <form method="post" action="payments.php" class="record-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="crud_action" value="create">
                    <div class="form-grid">
                        <label class="form-row">Student<select name="student_id" required><option value="">Choose a student</option><?php foreach ($students as $student): ?><option value="<?= (int) $student['id'] ?>"><?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></label>
                        <label class="form-row">Invoice<select name="invoice_id"><option value="">No invoice linked</option><?php foreach ($invoices as $invoice): ?><option value="<?= (int) $invoice['id'] ?>"><?= htmlspecialchars($invoice['invoice_no'] . ' - ' . $invoice['student'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></label>
                        <label class="form-row">Payment method<select name="method" required><option value="">Choose method</option><?php foreach (['Cash', 'Bank Deposit', 'Cheque', 'Mobile Money', 'Bursary'] as $method): ?><option><?= htmlspecialchars($method, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></label>
                        <label class="form-row">Amount<input name="amount" type="number" min="0.01" step="0.01" required></label>
                        <label class="form-row">Payment date<input name="payment_date" type="date" value="<?= date('Y-m-d') ?>" required></label>
                        <label class="form-row">Reference number<input name="reference_no" maxlength="50"></label>
                        <label class="form-row">Payer name<input name="payer_name" maxlength="100"></label>
                    </div>
                    <button class="btn btn-primary" type="submit">Save payment</button>
                </form>
            </section>

            <section class="content-grid">
                <article class="card">
                    <div class="panel-header">
                        <h2>Recent payments</h2>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Method</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($payments as $payment): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($payment['student'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($payment['method'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>$<?= number_format((float) $payment['amount'], 2) ?></td>
                                        <td><?= htmlspecialchars($payment['date'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="record-actions">
                                            <a class="btn btn-light" href="edit-record.php?type=payments&amp;id=<?= (int) $payment['id'] ?>">Edit</a>
                                            <form method="post" action="payments.php" onsubmit="return confirm('Delete this payment?');">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="crud_action" value="delete">
                                                <input type="hidden" name="id" value="<?= (int) $payment['id'] ?>">
                                                <button class="btn btn-danger" type="submit">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if ($payments === []): ?>
                                    <tr><td colspan="5" class="muted">No payment records found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </article>

                <article class="card summary-box">
                    <div class="panel-header">
                        <h3>Payment summary</h3>
                    </div>
                    <div>
                        <div class="muted">Recorded collections</div>
                        <h2>$<?= number_format((float) ($summary['collections'] ?? 0), 2) ?></h2>
                    </div>
                    <div>
                        <div class="muted">Open invoice balance</div>
                        <h3>$<?= number_format((float) ($summary['open_balance'] ?? 0), 2) ?></h3>
                    </div>
                    <div>
                        <div class="muted">Invoices awaiting payment</div>
                        <h3><?= number_format((int) ($summary['pending_invoices'] ?? 0)) ?></h3>
                    </div>
                </article>
            </section>
        </main>
    </div>
</body>
</html>
