<?php
require_once __DIR__ . '/../backend/includes/auth.php';

$user = currentUser();
if ($user !== null) {
    header('Location: pages/' . dashboardPageForRole($user['role']));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduFlow | Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="home-body">
    <main class="home-site">
        <header class="home-header">
            <a class="home-brand" href="index.php" aria-label="EduFlow home">
                <span class="home-brand-crop">
                    <img src="assets/images.jpg/logo.jpg" alt="EduFlow">
                </span>
            </a>
        </header>

        <section class="home-welcome">
            <div class="home-welcome-heading">
                <p class="home-eyebrow">Welcome to EduFlow</p>
                <h1>Your trusted partner in school financial management.</h1>
            </div>
            <div class="home-welcome-copy">
                <p class="home-intro">Manage school fees, invoices, payments, discounts, sponsorships, and expenditure in one secure platform.</p>
                <!--<p class="home-support">Designed for the people who keep our school running — so you can work smarter, faster, and with complete peace of mind.</p>-->
                <p class="home-slogan">Every shilling accounted for. Every learner supported.</p>
                <a class="btn btn-primary home-login" href="pages/login.php">Log in to get started</a>
            </div>
        </section>

        <div class="home-photo">
            <img src="assets/images.jpg/B869-School.jpg" alt="School building and grounds">
        </div>
    </main>
</body>
</html>