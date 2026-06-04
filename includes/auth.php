<?php
// Authentication Check
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get current page for active menu
$current_page = basename($_SERVER['PHP_SELF']);
