<?php
session_start();
include '../config.php';

// Check if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_POST) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    try {
        // Query the database for the admin user with enhanced security
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? AND status = 'active'");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        error_log("Login attempt - Username: " . $username);
        error_log("User found in DB: " . ($user ? "Yes" : "No"));
        
        if ($user) {
            // Check login attempts (simple rate limiting)
            if ($user['login_attempts'] >= 5) {
                $error = 'Account temporarily locked due to too many failed login attempts';
            } else {
                $passwordValid = password_verify($password, $user['password']);
                error_log("Password valid: " . ($passwordValid ? "Yes" : "No"));
                
                if ($passwordValid) {
                    // Reset login attempts and update last login
                    $stmt = $pdo->prepare("UPDATE admin_users SET login_attempts = 0, last_login = NOW() WHERE id = ?");
                    $stmt->execute([$user['id']]);
                    
                    // Set enhanced session variables
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_username'] = $username;
                    $_SESSION['admin_role'] = $user['role'];
                    $_SESSION['admin_full_name'] = $user['full_name'];
                    
                    header('Location: dashboard.php');
                    exit;
                } else {
                    // Increment login attempts
                    $stmt = $pdo->prepare("UPDATE admin_users SET login_attempts = login_attempts + 1 WHERE id = ?");
                    $stmt->execute([$user['id']]);
                    
                    $error = 'Invalid username or password';
                }
            }
        } else {
            $error = 'Invalid username or password';
        }
        
    } catch (PDOException $e) {
        $error = 'Database error. Please try again later.';
        error_log('Login error: ' . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo SITE_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .vintage-bg {
            background-image: url('../image/bg_style5.gif');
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
<body class="vintage-bg min-h-screen flex items-center justify-center">
    <div class="glass-effect rounded-3xl p-8 w-full max-w-md mx-4">
        <div class="text-center mb-8">
            <i class="fas fa-crown text-yellow-400 text-4xl mb-4"></i>
            <h1 class="text-2xl font-bold text-white mb-2">Admin Panel</h1>
            <p class="text-white opacity-80"><?php echo SITE_NAME; ?></p>
        </div>

        <?php if ($error): ?>
        <div class="bg-red-500 bg-opacity-20 border border-red-400 text-red-200 px-4 py-3 rounded-lg mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
        </div>
        <?php endif; ?>

        <form method="POST" class="space-y-6">
            <div>
                <label class="block text-white text-sm font-semibold mb-2">
                    <i class="fas fa-user mr-2"></i>Username
                </label>
                <input type="text" name="username" required
                       class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-30 transition"
                       placeholder="Enter username">
            </div>

            <div>
                <label class="block text-white text-sm font-semibold mb-2">
                    <i class="fas fa-lock mr-2"></i>Password
                </label>
                <input type="password" name="password" required
                       class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-30 transition"
                       placeholder="Enter password">
            </div>

            <button type="submit"
                    class="w-full bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 px-6 rounded-lg transition transform hover:scale-105">
                <i class="fas fa-sign-in-alt mr-2"></i>Login to Dashboard
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="../index.php" class="text-white opacity-80 hover:opacity-100 transition text-sm">
                <i class="fas fa-arrow-left mr-1"></i>Back to Website
            </a>
        </div>
    </div>
</body>
</html>