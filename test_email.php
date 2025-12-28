<?php
// Simple test to verify email configuration
include 'config.php';

// Include PHPMailer classes if available
if (file_exists('vendor/PHPMailer-master/src/PHPMailer.php')) {
    require_once 'vendor/PHPMailer-master/src/Exception.php';
    require_once 'vendor/PHPMailer-master/src/PHPMailer.php';
    require_once 'vendor/PHPMailer-master/src/SMTP.php';
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

echo "<h2>Email Configuration Test</h2>";

// Test 1: Check if PHPMailer classes are available
if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    echo "✅ PHPMailer classes are loaded<br>";
    
    try {
        $mail = new PHPMailer(true);
        
        // SMTP Configuration for GoDaddy
        $mail->isSMTP();
        $mail->Host = 'smtpout.secureserver.net';
        $mail->SMTPAuth = true;
        $mail->Username = 'info@leprestigemall.com';
        $mail->Password = 'Abeer@0312@';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->SMTPDebug = 2; // Enable verbose debug output
        
        echo "✅ PHPMailer configuration set<br>";
        echo "📧 SMTP Host: " . $mail->Host . "<br>";
        echo "📧 SMTP Port: " . $mail->Port . "<br>";
        echo "📧 SMTP User: " . $mail->Username . "<br>";
        
        // Test SMTP connection
        if ($mail->smtpConnect()) {
            echo "✅ SMTP Connection Successful!<br>";
            $mail->smtpClose();
        } else {
            echo "❌ SMTP Connection Failed<br>";
        }
        
    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ PHPMailer classes not available<br>";
}

// Test 2: Check basic mail() function
echo "<br><h3>Testing Basic mail() function:</h3>";
if (function_exists('mail')) {
    echo "✅ mail() function is available<br>";
} else {
    echo "❌ mail() function is not available<br>";
}

// Test 3: Check if we can send a test email (only if GET parameter is set)
if (isset($_GET['send_test'])) {
    echo "<br><h3>Sending Test Email:</h3>";
    
    try {
        $mail = new PHPMailer(true);
        
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = 'smtpout.secureserver.net';
        $mail->SMTPAuth = true;
        $mail->Username = 'info@leprestigemall.com';
        $mail->Password = 'Abeer@0312@';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        // Email content
        $mail->setFrom('info@leprestigemall.com', 'Le Prestige Mall Test');
        $mail->addAddress('inampathan0000000@gmail.com');
        $mail->Subject = 'Test Email from Le Prestige Mall';
        $mail->Body = 'This is a test email to verify the email configuration is working properly.';
        
        if ($mail->send()) {
            echo "✅ Test email sent successfully!<br>";
        } else {
            echo "❌ Failed to send test email<br>";
        }
        
    } catch (Exception $e) {
        echo "❌ Error sending test email: " . $e->getMessage() . "<br>";
    }
}

echo "<br><a href='?send_test=1'>Send Test Email</a><br>";
echo "<br><a href='contact.php'>Back to Contact Form</a>";
?>