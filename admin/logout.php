<?php
/**
 * Admin Logout
 */

require_once __DIR__ . '/../includes/functions.php';

// Clear all session data
session_unset();
session_destroy();

// Redirect to login page
header('Location: /ecmc/public/login.php');
exit;

