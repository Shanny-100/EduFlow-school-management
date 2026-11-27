<?php
require_once __DIR__ . '/../../backend/includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../../backend/includes/functions.php';

requireAuth();
requirePageAccess('dashboard.php');

if (isset($_GET['logout'])) {
    logoutUser();
    header('Location: login.php');
    exit;
}

$loadError = null;
$stats = loadPageRecords('getDashboardStats', $loadError);
$transactions = loadPageRecords('getDashboardTransactions', $loadError);
$activities = loadPageRecords('getRecentActivities', $loadError);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduFlow | Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body data-theme="light">
    <div class="page-shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-mark">E</div>
                <span>EduFlow</span>
            </div>

            <?php renderUserSidebar('dashboard.php'); ?>
        </aside>

        <main class="content">
            <header class="topbar">
                <div>
                    <p class="eyebrow">School overview</p>
                    <h1>Dashboard</h1>
                </div>
                <div class="header-actions">
                    <button type="button" class="btn btn-light theme-toggle" data-theme-toggle>🌙 Dark</button>
                    <a class="btn btn-light" href="reports.php">View reports</a>
                    <a class="btn btn-primary" href="invoices.php">New invoice</a>
                </div>
            </header>

            <?php if ($loadError !== null): ?>
                <div class="alert error"><?= htmlspecialchars($loadError, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <section class="stats-grid">
                <?php foreach ($stats as $stat): ?>
                    <article class="card stat-card">
                        <div class="stat-meta">
                            <small><?= htmlspecialchars($stat['label']) ?></small>
                            <p class="stat-value"><?= htmlspecialchars($stat['value']) ?></p>
                            <div class="delta <?= htmlspecialchars($stat['kind']) ?>"><?= htmlspecialchars($stat['delta']) ?></div>
                        </div>
                        <div class="stat-icon <?= htmlspecialchars($stat['icon']) ?>"><?= htmlspecialchars($stat['emoji']) ?></div>
                    </article>
                <?php endforeach; ?>
            </section>

            <section class="content-grid">
                <article class="card">
                    <div class="panel-header">
                        <h2>Recent transactions</h2>
                        <button class="btn btn-secondary">View all</button>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transactions as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['student']) ?></td>
                                        <td><?= htmlspecialchars($item['type']) ?></td>
                                        <td>$<?= number_format((float) $item['amount'], 2) ?></td>
                                        <td><span class="badge <?= htmlspecialchars($item['status_class']) ?>"><?= htmlspecialchars($item['status']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </article>

                <article class="card">
                    <div class="panel-header">
                        <h3>Upcoming tasks</h3>
                    </div>
                    <ul class="activity-list">
                        <?php foreach ($activities as $activity): ?>
                            <li>
                                <strong><?= htmlspecialchars($activity['title']) ?></strong>
                                <div class="muted"><?= htmlspecialchars($activity['detail']) ?></div>
                            </li>
                        <?php endforeach; ?>
                        <?php if ($activities === []): ?>
                            <li class="empty-state">There are no pending invoices.</li>
                        <?php endif; ?>
                    </ul>
                </article>
            </section>
        </main>
    </div>
</body>
</html>
