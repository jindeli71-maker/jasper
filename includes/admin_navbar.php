<?php
/**
 * Admin Navigation Bar
 */

if (!defined('INCLUDED')) {
    require_once __DIR__ . '/functions.php';
}
?>

<nav class="admin-navbar">
    <div class="container">
        <div class="admin-nav-brand">
            <a href="/ecmc/admin/dashboard.php">Admin Panel</a>
        </div>
        <ul class="admin-nav-menu">
            <li><a href="/ecmc/admin/dashboard.php">Dashboard</a></li>
            <li><a href="/ecmc/admin/users.php">Users</a></li>
            <li><a href="/ecmc/admin/products.php">Products</a></li>
            <li><a href="/ecmc/admin/categories.php">Categories</a></li>
            <li><a href="/ecmc/admin/orders.php">Orders</a></li>
            <li><a href="/ecmc/public/index.php" target="_blank">View Site</a></li>
            <li><a href="/ecmc/admin/logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

