<?php
include 'db.php';
session_start();

// Check if user is logged in, if not redirect to welcome page
if(!isset($_SESSION['user'])) {
    header("Location: welcome.php");
    exit();
} else {
    // If user is logged in, redirect to dashboard
    header("Location: dashboard.php");
    exit();
}
?>
