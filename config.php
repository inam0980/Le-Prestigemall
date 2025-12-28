<?php
// Timezone configuration - Set to Jeddah timezone
date_default_timezone_set('Asia/Riyadh');

// Database configuration - UPDATE WITH YOUR ACTUAL CREDENTIALS
$host = 'localhost'; // Your database host
$dbname = 'leprestige_mall'; // Your database name
$username = 'root'; // Your database username
$password = ''; // Your database password

try {
    // Connect to database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e) {
    // In production, log errors instead of displaying them
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection error. Please try again later.");
}

// Site configuration 
define('SITE_NAME', 'Le Prestige Mall');
define('SITE_URL', 'http://localhost/newleprestige/'); // Your site URL
define('SITE_EMAIL', 'info@leprestigemall.com');
define('SITE_PHONE', '+966 2 6067733');
define('SITE_PHONE_2', '+966 2 6067744');
define('SITE_FAX', '+966 2 6067755');
define('SITE_ADDRESS', 'King Abdul Aziz Road - Jeddah - K.S.A');
define('SITE_PO_BOX', 'P.O. Box 126864, 21352 Jeddah, Saudi Arabia');

// Social Media Links
define('SOCIAL_FACEBOOK', 'https://www.facebook.com/profile.php?id=61582419103042');
define('SOCIAL_INSTAGRAM', 'https://www.instagram.com/leprestigemall_94/');
define('SOCIAL_TIKTOK', 'https://www.tiktok.com/@leprestigemall_94?lang=en');
define('SOCIAL_TWITTER', 'https://x.com/');
define('SOCIAL_YOUTUBE', 'https://www.youtube.com/');

// Mall Location Coordinates
define('MALL_LATITUDE', '21.5662231445313');
define('MALL_LONGITUDE', '39.125057220459');
define('MALL_GOOGLE_MAPS_URL', 'https://www.google.com/maps/search/Le%20Prestige/@21.5662231445313,39.125057220459,17z');

// Working hours and Mall hours
if (!defined('WORKING_HOURS')) {
    define('WORKING_HOURS', 'Saturday - Thursday: 8:30 AM to 5:30 PM');
}
if (!defined('MALL_HOURS')) {
    define('MALL_HOURS', 'Mon - Sun: 10:00 AM - 10:00 PM');
}

// Security settings for production
define('DEBUG_MODE', false); // Set to false in production
define('LOG_ERRORS', true); // Enable error logging

// Email configuration for GoDaddy
define('SMTP_HOST', 'smtpout.secureserver.net'); // GoDaddy SMTP server
define('SMTP_USERNAME', 'info@leprestigemall.com'); // Your GoDaddy email
define('SMTP_PASSWORD', 'Abeer@0312@'); // Your actual email password
define('SMTP_PORT', 587); // GoDaddy SMTP port
define('SMTP_ENCRYPTION', 'tls'); // GoDaddy uses TLS