<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db.php';

// Kunin ang pangalan ng kasalukuyang file para sa active navigation styling
$current_page = basename($_SERVER['PHP_SELF']);

$stmt_settings = $pdo->query("SELECT store_name FROM settings LIMIT 1");
$settings = $stmt_settings->fetch();
$store_name = $settings ? $settings['store_name'] : 'Carenderia';
?>
<!DOCTYPE html>
<html lang="tl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($store_name); ?></title>
    <!-- Bootstrap 5.3 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<!-- Responsive Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="index.php">
            🍳 <?php echo htmlspecialchars($store_name); ?>
        </a>
        <!-- Hamburger Button para sa Mobile view -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto text-center py-2 py-lg-0">
                <li class="nav-item">
                    <a class="nav-link px-3 <?php echo ($current_page == 'index.php') ? 'active fw-bold' : ''; ?>" 
                       <?php echo ($current_page == 'index.php') ? 'aria-current="page"' : ''; ?> 
                       href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php echo ($current_page == 'menu.php') ? 'active fw-bold' : ''; ?>" 
                       <?php echo ($current_page == 'menu.php') ? 'aria-current="page"' : ''; ?> 
                       href="menu.php">Buong Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php echo ($current_page == 'gallery.php') ? 'active fw-bold' : ''; ?>" 
                       <?php echo ($current_page == 'gallery.php') ? 'aria-current="page"' : ''; ?> 
                       href="gallery.php">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php echo ($current_page == 'about.php') ? 'active fw-bold' : ''; ?>" 
                       <?php echo ($current_page == 'about.php') ? 'aria-current="page"' : ''; ?> 
                       href="about.php">About Us</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Wrapper para sa Content -->
<main class="flex-grow-1 py-4">
    <div class="container">