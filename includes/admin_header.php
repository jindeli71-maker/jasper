<?php
/**
 * Admin Page Header
 */

if (!defined('INCLUDED')) {
    define('INCLUDED', true);
    require_once __DIR__ . '/functions.php';
    requireAdmin();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? escape($pageTitle) . ' - ' : ''; ?>Admin Panel</title>
    <link rel="stylesheet" href="/ecmc/assets/css/style.css">
    <link rel="stylesheet" href="/ecmc/assets/css/admin.css">
</head>
<body class="admin-body">
    <?php include __DIR__ . '/admin_navbar.php'; ?>

