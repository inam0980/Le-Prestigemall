<?php
// Enhanced email functionality with PHPMailer
// Use this when you have proper SMTP credentials configured

function sendContactEmail($name, $email, $subject, $user_message) {
    // Check if PHPMailer files exist
    $phpmailer_path = __DIR__ . '/vendor/PHPMailer-master/src/';
    
    if (!file_exists($phpmailer_path . 'PHPMailer.php')) {
        error_log("PHPMailer not found at: " . $phpmailer_path);
        return false;
    }
    
    try {
        require_once $phpmailer_path . 'Exception.php';
        require_once $phpmailer_path . 'PHPMailer.php';
        require_once $phpmailer_path . 'SMTP.php';

        use PHPMailer\PHPMailer\PHPMailer;
        use PHPMailer\PHPMailer\SMTP;
        use PHPMailer\PHPMailer\Exception;

        $mail = new PHPMailer(true);

        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        
        // Disable SSL verification for local testing (remove in production)
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        // Recipients
        $mail->setFrom(SMTP_USERNAME, 'Le Prestige Mall Contact Form');
        $mail->addAddress('info@leprestigemall.com', 'Le Prestige Mall');
        $mail->addReplyTo($email, $name);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'New Contact Form Message: ' . $subject;
        
        $emailBody = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; }
                .header { color: #333; border-bottom: 2px solid #f4c430; padding-bottom: 10px; margin-bottom: 20px; }
                .info-section { margin: 20px 0; background: #f8f9fa; padding: 15px; border-radius: 5px; }
                .message-section { background: #f9f9f9; padding: 15px; border-left: 4px solid #f4c430; border-radius: 5px; margin: 20px 0; }
                .footer { margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #888; }
                .label { font-weight: bold; color: #555; }
            </style>
        </head>
        <body>
            <div class='container'>
                <h2 class='header'>New Contact Form Submission</h2>
                
                <div class='info-section'>
                    <h3 style='margin-top: 0; color: #555;'>Contact Information</h3>
                    <p><span class='label'>Name:</span> " . htmlspecialchars($name) . "</p>
                    <p><span class='label'>Email:</span> " . htmlspecialchars($email) . "</p>
                    <p><span class='label'>Subject:</span> " . htmlspecialchars($subject) . "</p>
                </div>
                
                <div class='message-section'>
                    <h3 style='margin-top: 0; color: #555;'>Message</h3>
                    " . nl2br(htmlspecialchars($user_message)) . "
                </div>
                
                <div class='footer'>
                    <p><strong>Le Prestige Mall</strong> - Website Contact Form</p>
                    <p>Received: " . date('F j, Y \a\t g:i A T') . "</p>
                    <p>You can reply directly to this email to respond to the sender.</p>
                </div>
            </div>
        </body>
        </html>";
        
        $mail->Body = $emailBody;
        
        // Alternative plain text version
        $mail->AltBody = "New contact form submission:\n\n" .
                        "Name: " . $name . "\n" .
                        "Email: " . $email . "\n" .
                        "Subject: " . $subject . "\n\n" .
                        "Message:\n" . $user_message . "\n\n" .
                        "Received: " . date('F j, Y \a\t g:i A T');

        return $mail->send();
        
    } catch (Exception $e) {
        error_log("PHPMailer Error: " . $e->getMessage());
        return false;
    }
}
?>