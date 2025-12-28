<?php
include 'config.php';

echo "<h2>📧 Email Configuration Status</h2>";
echo "<style>body{font-family:Arial;} .success{color:green;} .error{color:red;} .warning{color:orange;} .info{color:blue;}</style>";

// Check current email settings
echo "<div style='background:#f0f8ff;padding:15px;border:1px solid #ccc;border-radius:5px;margin:20px 0;'>";
echo "<h3>Current Email Configuration:</h3>";
echo "<p><strong>Receiving Email:</strong> info@leprestigemall.com</p>";
echo "<p><strong>SMTP Host:</strong> " . SMTP_HOST . "</p>";
echo "<p><strong>SMTP Username:</strong> " . SMTP_USERNAME . "</p>";
echo "<p><strong>SMTP Port:</strong> " . SMTP_PORT . "</p>";
echo "</div>";

// Test if mail function works
echo "<h3>Testing Email Functionality:</h3>";

if (function_exists('mail')) {
    echo "<p class='success'>✅ PHP mail() function is available</p>";
} else {
    echo "<p class='error'>❌ PHP mail() function is not available</p>";
}

// Test sending a simple email
if (isset($_POST['test_send'])) {
    $test_email = $_POST['test_email'];
    
    $to = $test_email;
    $subject = "Test Email from Le Prestige Mall";
    $message = "This is a test email from your Le Prestige Mall website.\n\n";
    $message .= "If you received this, your email system is working!\n\n";
    $message .= "Sent on: " . date('F j, Y g:i A');
    
    $headers = "From: info@leprestigemall.com\r\n";
    $headers .= "Reply-To: info@leprestigemall.com\r\n";
    
    $sent = mail($to, $subject, $message, $headers);
    
    if ($sent) {
        echo "<p class='success'>✅ Test email sent successfully to " . htmlspecialchars($test_email) . "</p>";
    } else {
        echo "<p class='error'>❌ Failed to send test email to " . htmlspecialchars($test_email) . "</p>";
    }
}

// Check if contact form messages are being saved
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM admin_messages");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p class='info'>📊 Messages in database: " . $result['count'] . "</p>";
    
    if ($result['count'] > 0) {
        echo "<p class='success'>✅ Contact form is saving messages to database</p>";
        
        // Show recent messages
        $stmt = $pdo->query("SELECT name, email, subject, created_at FROM admin_messages ORDER BY created_at DESC LIMIT 3");
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($messages) {
            echo "<h4>Recent Contact Messages:</h4>";
            echo "<table border='1' cellpadding='5' style='border-collapse:collapse; width:100%;'>";
            echo "<tr><th>Name</th><th>Email</th><th>Subject</th><th>Date</th></tr>";
            
            foreach ($messages as $msg) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($msg['name']) . "</td>";
                echo "<td>" . htmlspecialchars($msg['email']) . "</td>";
                echo "<td>" . htmlspecialchars($msg['subject']) . "</td>";
                echo "<td>" . date('M j, Y g:i A', strtotime($msg['created_at'])) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    }
} catch (PDOException $e) {
    echo "<p class='error'>❌ Database error: " . $e->getMessage() . "</p>";
}
?>

<form method="POST" style="margin:20px 0; padding:15px; border:1px solid #ccc; border-radius:5px;">
    <h3>🧪 Test Email Sending</h3>
    <p>
        <label><strong>Send test email to:</strong></label><br>
        <input type="email" name="test_email" placeholder="your-email@gmail.com" style="width:300px;padding:8px;margin:5px 0;" required>
    </p>
    <p>
        <button type="submit" name="test_send" style="background:#007cba;color:white;padding:10px 20px;border:none;border-radius:5px;cursor:pointer;">📤 Send Test Email</button>
    </p>
</form>

<div style='background:#fff3cd;padding:20px;border:1px solid #ffeaa7;border-radius:5px;margin:20px 0;'>
    <h3>⚠️ Why emails aren't reaching info@leprestigemall.com:</h3>
    
    <h4>🔍 Current Issues:</h4>
    <ul>
        <li><strong>Email account doesn't exist:</strong> info@leprestigemall.com needs to be created</li>
        <li><strong>No mail server:</strong> XAMPP localhost doesn't have email server</li>
        <li><strong>SMTP not configured:</strong> Need real SMTP credentials</li>
    </ul>
    
    <h4>✅ Solutions:</h4>
    
    <h5>Option 1: Use Your Gmail (Quick Setup)</h5>
    <p>Forward contact form emails to your existing Gmail:</p>
    <ol>
        <li>Change email address in contact.php from info@leprestigemall.com to your Gmail</li>
        <li>Test immediately - will work right away</li>
    </ol>
    
    <h5>Option 2: Set up Gmail for Business (Recommended)</h5>
    <ol>
        <li>Go to <a href="https://workspace.google.com" target="_blank">Google Workspace</a></li>
        <li>Set up business email for your domain</li>
        <li>Create info@leprestigemall.com</li>
        <li>Configure SMTP settings</li>
    </ol>
    
    <h5>Option 3: Use Hosting Provider Email</h5>
    <ol>
        <li>When you get hosting, create email account info@leprestigemall.com</li>
        <li>Get SMTP settings from hosting provider</li>
        <li>Update config.php with real SMTP details</li>
    </ol>
</div>

<div style='background:#e8f5e8;padding:15px;border:1px solid #28a745;border-radius:5px;margin:20px 0;'>
    <h3>🚀 Quick Fix for Now:</h3>
    <p>Want to receive emails immediately? I can change the email address in the contact form to your personal Gmail.</p>
    <p><strong>Just tell me your Gmail address and I'll update it right now!</strong></p>
</div>

<p><a href="contact.php" style='background:#28a745;color:white;padding:10px 20px;text-decoration:none;border-radius:5px; margin-right:10px;'>🔗 Test Contact Form</a>
<a href="admin/messages.php" style='background:#007cba;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>📋 View Admin Messages</a></p>