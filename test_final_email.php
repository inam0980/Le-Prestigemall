<?php
include 'config.php';

echo "<h2>📧 Email Configuration Test - Final Setup</h2>";
echo "<style>body{font-family:Arial;} .success{color:green;} .error{color:red;} .warning{color:orange;} .info{color:blue;}</style>";

echo "<div style='background:#d4edda;padding:15px;border:1px solid #c3e6cb;border-radius:5px;margin:20px 0;'>";
echo "<h3>✅ Configuration Updated!</h3>";
echo "<p><strong>SMTP Host:</strong> " . SMTP_HOST . "</p>";
echo "<p><strong>Username:</strong> " . SMTP_USERNAME . "</p>";
echo "<p><strong>Password:</strong> ******* (configured)</p>";
echo "<p><strong>Port:</strong> " . SMTP_PORT . "</p>";
echo "<p><strong>Encryption:</strong> " . SMTP_ENCRYPTION . "</p>";
echo "</div>";

// Test email configuration
if(isset($_POST['send_test'])) {
    $test_message = "Test email from Le Prestige Mall contact system.\n\n";
    $test_message .= "If you receive this email, your GoDaddy email configuration is working perfectly!\n\n";
    $test_message .= "Configuration Details:\n";
    $test_message .= "- SMTP Server: " . SMTP_HOST . "\n";
    $test_message .= "- Email: " . SMTP_USERNAME . "\n";
    $test_message .= "- Sent: " . date('F j, Y g:i A') . "\n\n";
    $test_message .= "Your contact form is now ready to receive messages!";
    
    // Try PHPMailer first
    $email_sent = false;
    
    if (file_exists('vendor/PHPMailer-master/src/PHPMailer.php')) {
        try {
            require_once 'vendor/PHPMailer-master/src/Exception.php';
            require_once 'vendor/PHPMailer-master/src/PHPMailer.php';
            require_once 'vendor/PHPMailer-master/src/SMTP.php';

            use PHPMailer\PHPMailer\PHPMailer;
            use PHPMailer\PHPMailer\Exception;

            $mail = new PHPMailer(true);

            // SMTP Configuration for GoDaddy
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USERNAME;
            $mail->Password = SMTP_PASSWORD;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = SMTP_PORT;
            
            // Disable SSL verification for testing
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            // Email settings
            $mail->setFrom(SMTP_USERNAME, 'Le Prestige Mall Test');
            $mail->addAddress('inampathan0000000@gmail.com');

            $mail->isHTML(false);
            $mail->Subject = 'Le Prestige Mall - Email Configuration Test';
            $mail->Body = $test_message;

            $email_sent = $mail->send();
            
            if($email_sent) {
                echo "<div class='success'>";
                echo "<h3>✅ SUCCESS! Email Sent Successfully!</h3>";
                echo "<p>Test email sent to <strong>inampathan0000000@gmail.com</strong></p>";
                echo "<p>Check your Gmail - the email should arrive within 1-2 minutes.</p>";
                echo "</div>";
            }
            
        } catch (Exception $e) {
            echo "<div class='error'>";
            echo "<h3>❌ PHPMailer Error:</h3>";
            echo "<p>Error: " . $e->getMessage() . "</p>";
            echo "</div>";
            
            echo "<div class='warning'>";
            echo "<h3>⚠️ Possible Issues:</h3>";
            echo "<ul>";
            echo "<li><strong>Password incorrect:</strong> Double-check GoDaddy email password</li>";
            echo "<li><strong>SMTP blocked:</strong> Some hosting providers block external SMTP</li>";
            echo "<li><strong>Authentication failed:</strong> Verify email account is active</li>";
            echo "<li><strong>Network issue:</strong> Check internet connection</li>";
            echo "</ul>";
            echo "</div>";
        }
    }
    
    // Fallback to simple mail()
    if (!$email_sent) {
        echo "<div class='info'>";
        echo "<h3>🔄 Trying fallback method...</h3>";
        echo "</div>";
        
        $to = 'inampathan0000000@gmail.com';
        $subject = 'Le Prestige Mall - Fallback Test Email';
        $headers = "From: info@leprestigemall.com\r\n";
        $headers .= "Reply-To: info@leprestigemall.com\r\n";
        
        $fallback_sent = mail($to, $subject, $test_message, $headers);
        
        if($fallback_sent) {
            echo "<div class='success'>";
            echo "<h3>✅ Fallback Email Sent!</h3>";
            echo "<p>Email sent using PHP mail() function to <strong>inampathan0000000@gmail.com</strong></p>";
            echo "</div>";
        } else {
            echo "<div class='error'>";
            echo "<h3>❌ Both methods failed</h3>";
            echo "<p>Neither PHPMailer nor PHP mail() worked. This might be a server configuration issue.</p>";
            echo "</div>";
        }
    }
}
?>

<div style='background:#f8f9fa;padding:20px;border:1px solid #dee2e6;border-radius:5px;margin:20px 0;'>
    <h3>🧪 Test Email Configuration</h3>
    <form method="POST">
        <p>Click the button below to send a test email to <code>inampathan0000000@gmail.com</code>:</p>
        <button type="submit" name="send_test" style="background:#007cba;color:white;padding:15px 30px;border:none;border-radius:5px;cursor:pointer;font-size:16px;">
            📤 Send Test Email
        </button>
    </form>
</div>

<div style='background:#fff3cd;padding:15px;border:1px solid #ffeaa7;border-radius:5px;margin:20px 0;'>
    <h3>📋 Next Steps:</h3>
    <ol>
        <li><strong>Test email configuration</strong> using the button above</li>
        <li><strong>If successful:</strong> Your contact form will work perfectly</li>
        <li><strong>If failed:</strong> Double-check GoDaddy email password or contact GoDaddy support</li>
        <li><strong>Wait for SPF propagation:</strong> Give it 30 minutes to 24 hours for full effect</li>
    </ol>
</div>

<div style='background:#e8f5e8;padding:15px;border:1px solid #28a745;border-radius:5px;margin:20px 0;'>
    <h3>🎯 Current Status:</h3>
    <ul>
        <li>✅ <strong>Password configured:</strong> Abeer@0312@</li>
        <li>✅ <strong>SMTP settings:</strong> GoDaddy smtpout.secureserver.net</li>
        <li>✅ <strong>SPF record:</strong> Should be added in GoDaddy DNS</li>
        <li>🔄 <strong>Ready to test:</strong> Click the test button above</li>
    </ul>
</div>

<p><a href="contact.php" style='background:#28a745;color:white;padding:10px 20px;text-decoration:none;border-radius:5px; margin-right:10px;'>🔗 Test Contact Form</a>
<a href="email_debug.php" style='background:#007cba;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>📊 Email Debug Info</a></p>