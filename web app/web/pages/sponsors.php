<?php
require_once __DIR__ . '/../../backend/includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../../backend/includes/functions.php';

requireAuth();
requirePageAccess('sponsors.php');

$formError = processPageCrud('sponsors', 'sponsors.php');
$message = $formError;
if ($formError === null) {
    $message = consumeFlashMessage();
}
$loadError = null;
$sponsors = loadPageRecords('getSponsors', $loadError);
$message = $message !== '' ? $message : (string) $loadError;
$messageType = $formError !== null || $loadError !== null ? 'error' : 'success';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduFlow | Sponsors</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body data-theme="light">
    <div class="page-shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-mark">E</div>
                <span>EduFlow</span>
            </div>

            <?php renderUserSidebar('sponsors.php'); ?>
        </aside>

        <main class="content">
            <header class="topbar">
                <div>
                    <p class="eyebrow">Funding and partnerships</p>
                    <h1>Sponsors</h1>
                </div>
                <div class="header-actions">
                    <a class="btn btn-primary" href="#add-sponsor">Add sponsor</a>
                </div>
            </header>

            <?php if ($message !== ''): ?>
                <div class="alert <?= $messageType ?>"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <section class="card" id="add-sponsor">
                <div class="panel-header"><h2>Add sponsor</h2></div>
                <form method="post" action="sponsors.php" class="record-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="crud_action" value="create">
                    <div class="form-grid">
                        <label class="form-row">Sponsor name<input name="sponsor_name" maxlength="100" required></label>
                        <label class="form-row">Contact person<input name="contact_person" maxlength="100"></label>
                        <label class="form-row">Phone<input name="phone" type="tel" maxlength="20"></label>
                        <label class="form-row">Email<input name="email" type="email" maxlength="100"></label>
                        <label class="form-row">Agreement details<textarea name="agreement_details" maxlength="255" rows="3"></textarea></label>
                    </div>
                    <button class="btn btn-primary" type="submit">Save sponsor</button>
                </form>
            </section>

            <section class="card">
                <div class="panel-header">
                    <h2>Sponsor directory</h2>
                    <span class="muted"><?= count($sponsors) ?> sponsors</span>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Sponsor</th>
                                <th>Contact person</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Sponsored students</th>
                                <th>Agreement</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sponsors as $sponsor): ?>
                                <tr>
                                    <td><?= htmlspecialchars($sponsor['sponsor_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($sponsor['contact_person'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($sponsor['phone'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($sponsor['email'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= number_format((int) $sponsor['sponsored_students']) ?></td>
                                    <td><?= htmlspecialchars($sponsor['agreement_details'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="record-actions">
                                        <a class="btn btn-light" href="edit-record.php?type=sponsors&amp;id=<?= (int) $sponsor['id'] ?>">Edit</a>
                                        <form method="post" action="sponsors.php" onsubmit="return confirm('Delete this sponsor? Sponsors with student sponsorships cannot be deleted.');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="crud_action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int) $sponsor['id'] ?>">
                                            <button class="btn btn-danger" type="submit">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if ($sponsors === []): ?>
                                <tr><td colspan="7" class="muted">No sponsor records found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
