<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/functions.php';

// Fetch global site settings
$site_settings = get_settings($pdo);
if(!$site_settings) {
    $site_settings = [
        'restaurant_name' => 'San Antón',
        'tagline' => 'Authentic Indian Flavours Crafted With Passion.',
        'phone' => '+1 234 567 8900',
        'email' => 'info@sananton.com',
        'address' => '123 Luxury Avenue, Food District, City 10001',
        'facebook_url' => '#',
        'instagram_url' => '#',
        'tripadvisor_url' => '#'
    ];
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>San Antón | Luxury Indian Restaurant & Bar</title>
    <meta name="description" content="Experience authentic Indian flavours, signature kebabs, and a premium bar selection at San Antón. Fine dining in a luxury setting.">
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="assets/images/favicon.ico" type="image/x-icon">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="assets/css/animations.css?v=<?= time() ?>">
</head>
<body>

    <!-- Preloader -->
    <div id="preloader">
        <img src="assets/images/logo.png" alt="San Antón Logo" class="loader-logo" onerror="this.onerror=null; this.src='https://via.placeholder.com/150x50?text=San+Anton'">
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="assets/images/logo.png" alt="<?= htmlspecialchars($site_settings['restaurant_name'] ?? 'San Antón') ?>" onerror="this.onerror=null; this.src='https://via.placeholder.com/150x50/1A0F0A/D4A017?text=<?= urlencode($site_settings['restaurant_name'] ?? 'San Antón') ?>'" style="max-height: 80px;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation" style="border-color: var(--primary-gold);">
                <span class="navbar-toggler-icon" style="background-image: url(\"data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28212, 160, 23, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e\");"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>" href="index.php"><?= t('nav_home') ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'about.php') ? 'active' : '' ?>" href="about.php"><?= t('nav_about') ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'menu.php') ? 'active' : '' ?>" href="menu.php"><?= t('nav_menu') ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'gallery.php') ? 'active' : '' ?>" href="gallery.php"><?= t('nav_gallery') ?></a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a class="btn btn-premium" href="reservation.php"><?= t('nav_book_table') ?></a>
                    </li>
                    
                    <!-- Language Switcher -->
                    <li class="nav-item dropdown ms-lg-3 mt-3 mt-lg-0">
                        <a class="nav-link dropdown-toggle" href="#" id="langDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: var(--primary-gold);">
                            <i class="fas fa-globe me-1"></i> <?= strtoupper($lang) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end bg-dark" aria-labelledby="langDropdown" style="border: 1px solid rgba(212, 160, 23, 0.3);">
                            <li><a class="dropdown-item <?= $lang == 'en' ? 'text-gold' : 'text-white' ?>" href="?lang=en">English</a></li>
                            <li><a class="dropdown-item <?= $lang == 'es' ? 'text-gold' : 'text-white' ?>" href="?lang=es">Español</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
