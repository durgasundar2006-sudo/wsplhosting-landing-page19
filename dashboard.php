<?php
session_start();

if (!isset($_SESSION['client_name'])) {
    header("Location: login.php");
    exit;
}

echo "Welcome back, " . htmlspecialchars($_SESSION['client_name']);
?>