<?php
// 🔥 Glory_5 COOL THEME CONFIG - ERROR FREE

define('SITE_NAME', 'Glory_5');
define('SITE_URL', 'http://localhost/glory_5');
define('CURRENCY', '$');

// Theme Colors (CSS Variables - No PHP Errors)
// define('PRIMARY_COLOR', '#00d4ff');      // Electric Blue
// define('SECONDARY_COLOR', '#ff6b9d');    // Neon Purple
// define('BACKGROUND_COLOR', '#0f0f23');   // Cosmic Dark
// define('CARD_BACKGROUND', 'rgba(255,255,255,0.05)');

// Database Config (Optional - Comment out if no DB)

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'glory5_shop');

// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Success message
echo "<!-- Glory_5 Config Loaded Successfully! 🚀 -->";

// Development: Show errors (Remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>