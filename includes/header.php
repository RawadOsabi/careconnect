<?php
if (!isset($pageTitle)) {
    $pageTitle = APP_NAME;
}
if (!isset($activePage)) {
    $activePage = '';
}
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CareConnect appointment booking system">
    <title><?= sanitize($pageTitle); ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
    <header class="site-header">
        <div class="logo">
            <a href="index.php">
                <img src="assets/img/effat-logo.png" alt="Effat University Logo" class="logo-img">
                <span class="logo-text"><?= APP_NAME; ?></span>
            </a>
        </div>
        <nav class="site-nav">
            <button class="nav-toggle" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <ul>
                <li class="<?= $activePage === 'home' ? 'active' : ''; ?>"><a href="index.php">Home</a></li>
                <li class="<?= $activePage === 'services' ? 'active' : ''; ?>"><a href="services.php">Services</a></li>
                <li class="<?= $activePage === 'book' ? 'active' : ''; ?>"><a href="book.php">Book</a></li>
                <li class="<?= $activePage === 'dashboard' ? 'active' : ''; ?>"><a href="dashboard.php">Dashboard</a></li>
                <?php if (is_logged_in()): ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="<?= $activePage === 'login' ? 'active' : ''; ?>"><a href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <?php if ($flash): ?>
        <div class="flash <?= sanitize($flash['type']); ?>">
            <?= sanitize($flash['message']); ?>
        </div>
    <?php endif; ?>

    <main class="page-content">


