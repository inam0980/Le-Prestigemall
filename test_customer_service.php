<?php
// Enable error reporting to see what's breaking
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php'; 

echo "Step 1: Config loaded<br>";
echo "SITE_NAME: " . SITE_NAME . "<br>";
echo "SITE_PHONE: " . SITE_PHONE . "<br>";
echo "SITE_EMAIL: " . SITE_EMAIL . "<br>";
echo "WORKING_HOURS: " . WORKING_HOURS . "<br>";
echo "MALL_HOURS: " . MALL_HOURS . "<br>";
echo "<br>All constants are working correctly!<br>";
echo "<br>If you see this message, the issue is NOT with config.php constants.";
?>
