<?php
// File: index.php (Root)
// Redirect ke dashboard atau login

session_start();

// Cek apakah user sudah login
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    // Redirect ke dashboard
    header("Location: pages/dashboard/");
    exit;
} else {
    // Redirect ke login
    header("Location: login.php");
    exit;
}
?>