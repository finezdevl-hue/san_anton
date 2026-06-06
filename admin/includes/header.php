<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_once 'auth.php';

check_login();

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | San Antón</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');
        
        body { font-family: 'Outfit', sans-serif; background-color: #f8f9fa; color: #1A0F0A; }
        
        /* Premium Sidebar */
        .sidebar { position: fixed; top: 0; bottom: 0; left: 0; z-index: 1000; overflow-y: auto; overflow-x: hidden; background: #1A0F0A; border-right: 1px solid rgba(212, 160, 23, 0.1); padding-top: 30px; box-shadow: 4px 0 15px rgba(0,0,0,0.2); }
        @media (max-width: 767.98px) { .sidebar { top: 60px; } }
        
        /* Mobile Header */
        .mobile-header { background: #1A0F0A; border-bottom: 1px solid rgba(212, 160, 23, 0.2); z-index: 1050; }
        .sidebar .brand-title { letter-spacing: 2px; font-weight: 700; text-transform: uppercase; margin-bottom: 5px; }
        .sidebar .nav-item { margin-bottom: 5px; }
        .sidebar a { color: #b3a093; text-decoration: none; padding: 12px 15px; display: flex; align-items: center; border-radius: 8px; margin: 0 10px; transition: all 0.3s ease; font-size: 0.95rem; line-height: 1.4; white-space: normal; }
        .sidebar a:hover, .sidebar a.active { background: rgba(212, 160, 23, 0.15); color: #D4A017; transform: translateX(5px); font-weight: 600; border-left: 3px solid #D4A017; }
        .sidebar i { margin-right: 10px; width: 20px; text-align: center; font-size: 1.1rem; flex-shrink: 0; }
        
        /* Main Content */
        .main-content { padding: 30px; background-color: #f8f9fa; min-height: 100vh; }
        .main-content h1, .main-content h2, .main-content h3 { color: #1A0F0A; font-weight: 600; }
        
        /* Premium Cards */
        .card { background-color: #ffffff; border: 1px solid rgba(0, 0, 0, 0.05); border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.05); color: #1A0F0A; }
        .card-header { background-color: #ffffff; border-bottom: 1px solid rgba(0, 0, 0, 0.05); border-radius: 12px 12px 0 0 !important; color: #1A0F0A; }
        .card-body { background-color: transparent; }
        .premium-admin-card { border-radius: 15px; overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .premium-admin-card:hover { transform: translateY(-5px); box-shadow: 0 12px 25px rgba(212, 160, 23, 0.15) !important; }
        .bg-gradient-gold { background: linear-gradient(135deg, #F5C542 0%, #D4A017 100%); color: #1A0F0A !important; border: none; }
        .bg-gradient-gold h6, .bg-gradient-gold h3, .bg-gradient-gold i { color: #1A0F0A !important; }
        .text-dark-brown { color: #1A0F0A; }
        .text-gold { color: #D4A017; }
        
        /* Inputs & Forms */
        .form-control, .form-select { background-color: #ffffff; border: 1px solid #ced4da; color: #495057; border-radius: 8px; padding: 10px 15px; transition: all 0.3s ease; }
        .form-control:focus, .form-select:focus { background-color: #ffffff; border-color: #D4A017; box-shadow: 0 0 0 0.25rem rgba(212, 160, 23, 0.25); color: #495057; }
        .form-label { color: #1A0F0A; font-weight: 500; }
        
        /* Buttons */
        .btn-gold, .btn-primary { background: linear-gradient(135deg, #D4A017 0%, #F5C542 100%); color: #1A0F0A; border: none; font-weight: 600; border-radius: 8px; transition: all 0.3s ease; }
        .btn-gold:hover, .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(212, 160, 23, 0.4); color: #1A0F0A; }
        .btn-outline-primary { color: #D4A017; border-color: #D4A017; }
        .btn-outline-primary:hover { background-color: #D4A017; color: #1A0F0A; }
        .btn-secondary { background-color: #e9ecef; border: 1px solid #ced4da; color: #495057; }
        .btn-secondary:hover { background-color: #dde2e6; color: #212529; }
        
        /* Tables */
        .table { color: #1A0F0A; border-color: rgba(0, 0, 0, 0.05); }
        .table-light { background-color: #f8f9fa !important; color: #495057; }
        .table-light th { background-color: transparent !important; color: #1A0F0A !important; border-bottom: 2px solid rgba(212, 160, 23, 0.2); }
        .table-hover tbody tr:hover { background-color: rgba(212, 160, 23, 0.05); color: #1A0F0A; }
        .table td, .table th { background-color: transparent !important; border-color: rgba(0, 0, 0, 0.05); vertical-align: middle; }
        
        /* Alerts */
        .alert-success { background-color: rgba(25, 135, 84, 0.1); border: 1px solid rgba(25, 135, 84, 0.3); color: #198754; }
    </style>
</head>
<body>

<!-- Mobile Header -->
<header class="navbar navbar-dark sticky-top mobile-header flex-md-nowrap p-3 shadow d-md-none">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 text-gold fw-bold" href="#">San Antón</a>
    <button class="navbar-toggler position-absolute d-md-none collapsed end-0 me-3" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation" style="top: 15px; border-color: #D4A017;">
        <span class="navbar-toggler-icon"></span>
    </button>
</header>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
            <div class="text-center mb-5 mt-2">
                <img src="../assets/images/logo.png" alt="San Antón" class="img-fluid px-4" onerror="this.onerror=null; this.src='https://via.placeholder.com/200x60/1A0F0A/D4A017?text=San+Anton'">
                <p class="small text-white-50 mt-3 mb-0" style="letter-spacing: 1px; font-weight: 600;">ADMIN WORKSPACE</p>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>" href="dashboard.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'categories.php') ? 'active' : '' ?>" href="categories.php">
                        <i class="fas fa-tags"></i> Categories
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'menu_management.php') ? 'active' : '' ?>" href="menu_management.php">
                        <i class="fas fa-utensils"></i> Menu Management
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'todays_special.php') ? 'active' : '' ?>" href="todays_special.php">
                        <i class="fas fa-star"></i> Today's Specials
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'reservations.php') ? 'active' : '' ?>" href="reservations.php">
                        <i class="fas fa-calendar-check"></i> Reservations
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <a class="nav-link <?= ($current_page == 'settings.php') ? 'active' : '' ?>" href="settings.php">
                        <i class="fas fa-cogs"></i> Site Settings
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><?= ucfirst(str_replace('.php', '', str_replace('_', ' ', $current_page))) ?></h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="../index.php" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-external-link-alt"></i> View Website
                    </a>
                </div>
            </div>
