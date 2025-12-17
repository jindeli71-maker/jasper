<?php
/**
 * Path Configuration
 * 
 * If the project path is not /ecmc/, please modify BASE_PATH in this file
 */

// Project base path (without trailing slash)
define('BASE_PATH', '/ecmc');

// Module paths
define('PUBLIC_PATH', BASE_PATH . '/public');
define('ADMIN_PATH', BASE_PATH . '/admin');
define('ASSETS_PATH', BASE_PATH . '/assets');
define('INCLUDES_PATH', BASE_PATH . '/includes');

// Asset paths
define('CSS_PATH', ASSETS_PATH . '/css');
define('JS_PATH', ASSETS_PATH . '/js');
define('IMAGES_PATH', ASSETS_PATH . '/images');
define('PRODUCT_IMAGES_PATH', IMAGES_PATH . '/products');

// Helper function: Generate URL
function url($path) {
    return BASE_PATH . '/' . ltrim($path, '/');
}

// Helper function: Generate asset URL
function asset($path) {
    return ASSETS_PATH . '/' . ltrim($path, '/');
}

