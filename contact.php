<?php
session_start();
include 'config.php';

// Include PHPMailer classes if available
if (file_exists('vendor/PHPMailer-master/src/PHPMailer.php')) {
    require_once 'vendor/PHPMailer-master/src/Exception.php';
    require_once 'vendor/PHPMailer-master/src/PHPMailer.php';
    require_once 'vendor/PHPMailer-master/src/SMTP.php';
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Initialize variables
$message = '';
$error = '';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $user_message = trim($_POST['message']);

    // Validate form data
    if (empty($name) || empty($email) || empty($subject) || empty($user_message)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Store message in admin_messages table
        try {
            $stmt = $pdo->prepare("INSERT INTO admin_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $user_message]);
            
            // Send email notification using proper Gmail SMTP
            $email_sent = false;
            
            // Try to send email using PHPMailer if available
            if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
                try {
                    $mail = new PHPMailer(true);

                    // SMTP Configuration for GoDaddy
                    $mail->isSMTP();
                    $mail->Host = 'smtpout.secureserver.net'; // GoDaddy SMTP server
                    $mail->SMTPAuth = true;
                    $mail->Username = 'info@leprestigemall.com'; // Your GoDaddy email
                    $mail->Password = 'Abeer@0312@'; // Your actual email password from GoDaddy
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    // Email settings
                    $mail->setFrom('info@leprestigemall.com', 'Le Prestige Mall Website');
                    $mail->addAddress('info@leprestigemall.com'); // Send to info@leprestigemall.com only
                    $mail->addReplyTo($email, $name); // Reply goes to original sender

                    $mail->isHTML(true);
                    $mail->Subject = 'New Contact Form Message: ' . $subject;
                    
                    $mail->Body = "
                    <div style='font-family: Arial, sans-serif; max-width: 600px;'>
                        <h2 style='color: #333; border-bottom: 2px solid #f4c430;'>New Contact Message</h2>
                        <div style='margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 5px;'>
                            <h3>Contact Information:</h3>
                            <p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>
                            <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
                            <p><strong>Subject:</strong> " . htmlspecialchars($subject) . "</p>
                        </div>
                        <div style='margin: 20px 0; padding: 15px; background: #fff; border-left: 4px solid #f4c430;'>
                            <h3>Message:</h3>
                            " . nl2br(htmlspecialchars($user_message)) . "
                        </div>
                        <div style='margin-top: 20px; padding-top: 10px; border-top: 1px solid #eee; font-size: 12px; color: #666;'>
                            <p>Sent from Le Prestige Mall website on " . date('F j, Y \a\t g:i A') . "</p>
                        </div>
                    </div>";

                    $email_sent = $mail->send();
                    
                } catch (Exception $e) {
                    error_log("PHPMailer Error: " . $e->getMessage());
                    $email_sent = false;
                }
            }
            
            // Fallback to simple mail() if PHPMailer fails
            if (!$email_sent) {
                $to = 'info@leprestigemall.com'; // Send to info@leprestigemall.com only
                $email_subject = 'New Contact Form Message: ' . $subject;
                $email_body = "New contact form submission:\n\n";
                $email_body .= "Name: " . $name . "\n";
                $email_body .= "Email: " . $email . "\n";
                $email_body .= "Subject: " . $subject . "\n";
                $email_body .= "Message: " . $user_message . "\n\n";
                $email_body .= "Date: " . date('F j, Y g:i A') . "\n";
                
                $headers = "From: info@leprestigemall.com\r\n";
                $headers .= "Reply-To: " . $email . "\r\n";
                $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
                
                $email_sent = mail($to, $email_subject, $email_body, $headers);
            }
            
            if ($email_sent) {
                $message = "Your message has been sent successfully! We will get back to you soon.";
            } else {
                $message = "Your message has been saved successfully! We will review it and get back to you soon.";
            }
            
        } catch (PDOException $e) {
            $error = "Failed to send message. Please try again later.";
            error_log("Database error: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - <?php echo SITE_NAME; ?></title>
  <?php include 'includes/meta_tags.php'; ?>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .vintage-bg {
            background-image: url('image/bg_style5.gif');
            background-repeat: repeat;
            background-size: auto;
        }
        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="vintage-bg min-h-screen">
    
    <?php include 'includes/header.php'; ?>

    <!-- Contact Section -->
    <section class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <h1 class="text-4xl font-bold text-white mb-2">Contact Us</h1>
                <p class="text-xl text-white opacity-90">Get in touch with us</p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div class="glass-effect rounded-2xl p-8">
                    <h2 class="text-2xl font-bold text-white mb-6">Send us a Message</h2>
                    
                    <!-- Success/Error Messages -->
                    <?php if ($error): ?>
                        <div class="mb-6 p-4 bg-red-500 bg-opacity-20 border border-red-500 rounded-lg">
                            <p class="text-red-200 text-sm flex items-center">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <?php echo htmlspecialchars($error); ?>
                            </p>
                        </div>
                    <?php endif; ?>

                    <?php if ($message): ?>
                        <div class="mb-6 p-4 bg-green-500 bg-opacity-20 border border-green-500 rounded-lg">
                            <p class="text-green-200 text-sm flex items-center">
                                <i class="fas fa-check-circle mr-2"></i>
                                <?php echo htmlspecialchars($message); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="space-y-6">
                        <div>
                            <label class="block text-white text-sm font-medium mb-2">Name</label>
                            <input type="text" name="name" required
                                   class="w-full px-4 py-2 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400" 
                                   placeholder="Your Name">
                        </div>
                        <div>
                            <label class="block text-white text-sm font-medium mb-2">Email</label>
                            <input type="email" name="email" required
                                   class="w-full px-4 py-2 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400" 
                                   placeholder="your.email@example.com">
                        </div>
                        <div>
                            <label class="block text-white text-sm font-medium mb-2">Subject</label>
                            <input type="text" name="subject" required
                                   class="w-full px-4 py-2 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400" 
                                   placeholder="Subject">
                        </div>
                        <div>
                            <label class="block text-white text-sm font-medium mb-2">Message</label>
                            <textarea rows="4" name="message" required
                                      class="w-full px-4 py-2 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400" 
                                      placeholder="Your message"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 rounded-lg transition">
                            Send Message
                        </button>
                    </form>
                </div>

                <!-- Contact Info -->
                <div class="space-y-8">
                    <div class="glass-effect rounded-2xl p-8">
                        <h2 class="text-2xl font-bold text-white mb-6">Get in Touch</h2>
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <i class="fas fa-phone text-yellow-400 text-xl mr-4 mt-1"></i>
                                <div>
                                    <h3 class="text-white font-semibold mb-1">Phone Numbers</h3>
                                    <p class="text-white opacity-80">Tel 1: +966 2 6067733</p>
                                    <p class="text-white opacity-80">Tel 2: +966 2 6067744</p>
                                    <p class="text-white opacity-80">Fax: +966 2 6067755</p>
                                </div>
                            </div>
                        
                            <div class="flex items-start">
                                <i class="fas fa-map-marker-alt text-yellow-400 text-xl mr-4 mt-1"></i>
                                <div>
                                    <h3 class="text-white font-semibold mb-1">Address</h3>
                                    <p class="text-white opacity-80">P.O. Box 126864</p>
                                    <p class="text-white opacity-80">21352 Jeddah, Saudi Arabia</p>
                                    <p class="text-white opacity-80">King Abdul Aziz Road - Jeddah - K.S.A</p>
                                </div>
                            </div>
                        
                            <div class="flex items-start">
                                <i class="fas fa-envelope text-yellow-400 text-xl mr-4 mt-1"></i>
                                <div>
                                    <h3 class="text-white font-semibold mb-1">Email</h3>
                                    <p class="text-white opacity-80">info@leprestigemall.com</p>
                                </div>
                            </div>
                        
                            <div class="flex items-start">
                                <i class="fas fa-clock text-yellow-400 text-xl mr-4 mt-1"></i>
                                <div>
                                    <h3 class="text-white font-semibold mb-1">Working Hours</h3>
                                    <p class="text-white opacity-80">Saturday - Thursday:</p>
                                    <p class="text-white opacity-80">8:30 AM to 5:30 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="glass-effect rounded-2xl p-8">
                        <h3 class="text-xl font-bold text-white mb-4">Follow Us</h3>
                        <div class="flex space-x-4 flex-wrap gap-y-3">
                            <a href="<?php echo SOCIAL_FACEBOOK; ?>" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-full transition" title="Follow us on Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="<?php echo SOCIAL_TWITTER; ?>" target="_blank" class="bg-blue-400 hover:bg-blue-500 text-white p-3 rounded-full transition" title="Follow us on Twitter/X">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="<?php echo SOCIAL_INSTAGRAM; ?>" target="_blank" class="bg-pink-600 hover:bg-pink-700 text-white p-3 rounded-full transition" title="Follow us on Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="<?php echo SOCIAL_YOUTUBE; ?>" target="_blank" class="bg-red-600 hover:bg-red-700 text-white p-3 rounded-full transition" title="Subscribe to our YouTube">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="<?php echo SOCIAL_TIKTOK; ?>" target="_blank" class="bg-black hover:bg-gray-800 text-white p-3 rounded-full transition" title="Follow us on TikTok">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>