<?php
require_once __DIR__ . '/../../backend/includes/auth.php';

function renderUserSidebar(string $activePage): void
{
    $user = currentUser();
    if ($user === null) {
        throw new RuntimeException('A signed-in user is required to render the sidebar.');
    }

    $pages = [
        'dashboard.php' => 'Dashboard',
        'students.php' => 'Students',
        'invoices.php' => 'Invoices',
        'payments.php' => 'Payments',
        'expenses.php' => 'Expenses',
        'sponsors.php' => 'Sponsors',
        'admin-records.php' => 'Database records',
        'reports.php' => 'Reports',
    ];

    echo '<div class="user-identity">';
    echo '<span class="user-identity-name">' . htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') . '</span>';
    echo '<span class="user-identity-role">' . htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') . '</span>';
    echo '</div>';
    echo '<div class="sidebar-section">';
    echo '<p class="nav-label">Your workspace</p>';
    echo '<nav class="nav-links">';

    foreach (allowedPagesForRole($user['role']) as $page) {
        if (!isset($pages[$page])) {
            continue;
        }

        $databasePages = [
            'classes.php', 'discounts.php', 'expense-categories.php', 'fee-items.php',
            'fee-structures.php', 'invoice-lines.php', 'student-sponsorships.php',
            'terms.php', 'bank-accounts.php', 'users.php', 'audit-log.php',
        ];
        $isDatabasePage = in_array($activePage, $databasePages, true);
        $active = ($page === $activePage || ($page === 'admin-records.php' && $isDatabasePage)) ? ' active' : '';
        $href = $page === 'admin-records.php'
            ? ($user['role'] === 'Auditor' ? 'audit-log.php' : 'classes.php')
            : $page;
        echo '<a class="nav-link' . $active . '" href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '">';
        echo htmlspecialchars($pages[$page], ENT_QUOTES, 'UTF-8') . '</a>';
    }

    echo '<form class="logout-form" method="post" action="login.php">';
    echo '<input type="hidden" name="action" value="logout">';
    echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') . '">';
    echo '<button class="nav-link nav-link-button" type="submit">Logout</button>';
    echo '</form>';
    echo '</nav>';
    echo '</div>';
}
