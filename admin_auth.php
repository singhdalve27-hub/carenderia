<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Kung walang active session para sa admin, ibalik sa login page
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
?>