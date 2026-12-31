<?php
session_start();

if (!isset($_SESSION['client_name'])) {
    header("Location: login.php");
    exit;
}

echo "Welcome to Billing, " . htmlspecialchars($_SESSION['client_name']);
?>