<?php
/**
 * Public Navigation Bar
 */

if (!defined('INCLUDED')) {
    require_once __DIR__ . '/functions.php';
}
$cartCount = getCartItemCount();
?>

<nav class="navbar">
    <div class="container">
        <div class="nav-brand">
            <a href="/ecmc/public/index.php">EC Store</a>
        </div>
        <ul class="nav-menu">
            <li><a href="/ecmc/public/index.php">Home</a></li>
            <li><a href="/ecmc/public/shop.php">Shop</a></li>
            <li>
                <a href="/ecmc/public/cart.php" class="cart-link">
                    Cart
                    <?php if ($cartCount > 0): ?>
                        <span class="cart-badge"><?php echo $cartCount; ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <?php if (isLoggedIn()): ?>
                <?php if (isAdmin()): ?>
                    <li><a href="/ecmc/admin/dashboard.php">Admin</a></li>
                <?php endif; ?>
                <li><a href="/ecmc/public/profile.php">Profile</a></li>
                <li><a href="/ecmc/public/logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="/ecmc/public/login.php">Login</a></li>
                <li><a href="/ecmc/public/register.php">Register</a></li>
            <?php endif; ?>
        </ul>
        <button class="nav-toggle" id="navToggle">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>

