<?php
/**
 * Admin Index - Redirect to dashboard or login
 */

require_once __DIR__ . '/../includes/functions.php';

// If already logged in as admin, redirect to dashboard
if (isAdmin()) {
    header('Location: /ecmc/admin/dashboard.php');
    exit;
}

// Otherwise redirect to login page (can use admin login page or public login page)
header('Location: /ecmc/public/login.php');
exit;

