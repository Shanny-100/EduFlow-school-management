<?php
require_once __DIR__ . '/../../backend/includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../../backend/includes/functions.php';

requireAuth();
requirePageAccess('reports.php');

$loadError = null;
$summary = loadPageRecords('getReportSummary', $loadError);
$financialTotal = (float) ($summary['collections'] ?? 0) + (float) ($summary['expenses'] ?? 0);
$incomeWidth = $financialTotal > 0 ? (float) $summary['collections'] / $financialTotal * 100 : 0;
$expenseWidth = $financialTotal > 0 ? (float) $summary['expenses'] / $financialTotal * 100 : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduFlow | Reports</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body data-theme="light">
    <div class="page-shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-mark">E</div>
                <span>EduFlow</span>
            </div>

            <?php renderUserSidebar('reports.php'); ?>
        </aside>

        <main class="content">
            <header class="topbar">
                <div>
                    <p class="eyebrow">Performance</p>
                    <h1>Reports</h1>
                </div>
                <div class="header-actions">
                    <span class="muted">Current database totals</span>
                </div>
            </header>

            <?php if ($loadError !== null): ?>
                <div class="alert error"><?= htmlspecialchars($loadError, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <section class="stats-grid">
                <article class="card stat-card">
                    <div class="stat-meta">
                        <small>Enrollment</small>
                        <p class="stat-value"><?= number_format((int) ($summary['students'] ?? 0)) ?></p>
                        <div class="delta positive">Current enrollment</div>
                    </div>
                    <div class="stat-icon icon-blue">🎓</div>
                </article>
                <article class="card stat-card">
                    <div class="stat-meta">
                        <small>Collections</small>
                        <p class="stat-value">$<?= number_format((float) ($summary['collections'] ?? 0), 2) ?></p>
                        <div class="delta positive">Payments recorded</div>
                    </div>
                    <div class="stat-icon icon-green">📈</div>
                </article>
                <article class="card stat-card">
                    <div class="stat-meta">
                        <small>Expenses</small>
                        <p class="stat-value">$<?= number_format((float) ($summary['expenses'] ?? 0), 2) ?></p>
                        <div class="delta negative">Expenses recorded</div>
                    </div>
                    <div class="stat-icon icon-orange">📉</div>
                </article>
            </section>

            <section class="content-grid">
                <article class="card">
                    <div class="panel-header">
                        <h2>Revenue vs expenses</h2>
                    </div>
                    <div class="summary-box">
                        <div>
                            <div class="muted">Income</div>
                            <h3>$<?= number_format((float) ($summary['collections'] ?? 0), 2) ?></h3>
                            <div class="progress-bar"><span style="width:<?= number_format($incomeWidth, 2, '.', '') ?>%"></span></div>
                        </div>
                        <div>
                            <div class="muted">Costs</div>
                            <h3>$<?= number_format((float) ($summary['expenses'] ?? 0), 2) ?></h3>
                            <div class="progress-bar"><span style="width:<?= number_format($expenseWidth, 2, '.', '') ?>%"></span></div>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <div class="panel-header">
                        <h3>Top insights</h3>
                    </div>
                    <ul class="list">
                        <li>
                            <div>
                                <strong>Recorded payments</strong>
                                <div class="muted">$<?= number_format((float) ($summary['collections'] ?? 0), 2) ?> collected</div>
                            </div>
                            <span class="badge paid">Total</span>
                        </li>
                        <li>
                            <div>
                                <strong>Pending balances</strong>
                                <div class="muted">$<?= number_format((float) ($summary['open_balance'] ?? 0), 2) ?> open</div>
                            </div>
                            <span class="badge pending">Open</span>
                        </li>
                        <li>
                            <div>
                                <strong>Operating budget</strong>
                                <div class="muted">$<?= number_format((float) ($summary['expenses'] ?? 0), 2) ?> total recorded</div>
                            </div>
                            <span class="badge overdue">Total</span>
                        </li>
                    </ul>
                </article>
            </section>
        </main>
    </div>
</body>
</html>
