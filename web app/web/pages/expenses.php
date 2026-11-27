<?php
require_once __DIR__ . '/../../backend/includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../../backend/includes/functions.php';

requireAuth();
requirePageAccess('expenses.php');

$formError = processPageCrud('expenses', 'expenses.php');
$message = $formError;
if ($formError === null) {
    $message = consumeFlashMessage();
}
$loadError = null;
$expenses = loadPageRecords('getExpenses', $loadError);
$message = $message !== '' ? $message : (string) $loadError;
$messageType = $formError !== null || $loadError !== null ? 'error' : 'success';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduFlow | Expenses</title>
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

            <?php renderUserSidebar('expenses.php'); ?>
        </aside>

        <main class="content" data-api-resource="expenses">
            <header class="topbar">
                <div>
                    <p class="eyebrow">Operations</p>
                    <h1>Expenses</h1>
                </div>
                <div class="header-actions">
                    <a class="btn btn-primary" href="#add-expense">Add expense</a>
                </div>
            </header>

            <?php if ($message !== ''): ?>
                <div class="alert <?= $messageType ?>"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <section class="card" id="add-expense">
                <div class="panel-header"><h2>Add expense</h2></div>
                <form method="post" action="expenses.php" class="record-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="crud_action" value="create">
                    <div class="form-grid">
                        <label class="form-row">Category<input name="category" maxlength="60" required></label>
                        <label class="form-row">Budget<input name="budget" type="number" min="0" step="0.01" required></label>
                        <label class="form-row">Spent<input name="spent" type="number" min="0" step="0.01" required></label>
                    </div>
                    <p class="muted">Remaining budget is calculated automatically.</p>
                    <button class="btn btn-primary" type="submit">Save expense</button>
                </form>
            </section>

            <section class="card">
                <div class="panel-header">
                    <h2>Expense breakdown</h2>
                    <span class="muted"><?= count($expenses) ?> categories</span>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Budget</th>
                                <th>Spent</th>
                                <th>Remaining</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($expenses as $expense): ?>
                                <tr>
                                    <td><?= htmlspecialchars($expense['category'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>$<?= number_format((float) $expense['budget'], 2) ?></td>
                                    <td>$<?= number_format((float) $expense['spent'], 2) ?></td>
                                    <td>$<?= number_format((float) $expense['remaining'], 2) ?></td>
                                    <td class="record-actions">
                                        <a class="btn btn-light" href="edit-record.php?type=expenses&amp;id=<?= (int) $expense['id'] ?>">Edit</a>
                                        <form method="post" action="expenses.php" onsubmit="return confirm('Delete this expense?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="crud_action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int) $expense['id'] ?>">
                                            <button class="btn btn-danger" type="submit">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if ($expenses === []): ?>
                                <tr><td colspan="5" class="muted">No expense records found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
