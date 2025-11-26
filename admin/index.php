<?php
/**
 * Admin Panel Index
 * Redirects to login if not authenticated, or dashboard if authenticated
 */

require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
} else {
    header('Location: login.php');
    exit;
}
?>

