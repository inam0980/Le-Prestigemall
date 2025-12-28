<?php
session_start();
include 'config.php';

$error_message = '';
$success_message = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error_message = "Please fill in all fields.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_logged_in'] = true;
                
                // Redirect to intended page or home
                $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
                header("Location: $redirect");
                exit();
            } else {
                $error_message = "Invalid email or password.";
            }
        } catch (PDOException $e) {
            $error_message = "Login error. Please try again.";
        }
    }
}

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $first_name = trim($_POST['reg_first_name']);
    $last_name = trim($_POST['reg_last_name']);
    $email = trim($_POST['reg_email']);
    $password = $_POST['reg_password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = trim($_POST['phone']);
    
    // Generate username from email (part before @)
    $username = strtolower(explode('@', $email)[0]);
    
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_message = "Please fill in all required fields.";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters long.";
    } else {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $error_message = "Email already registered. Please use a different email.";
            } else {
                // Create new user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, first_name, last_name, email, password, phone, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
                $stmt->execute([$username, $first_name, $last_name, $email, $hashed_password, $phone]);
                
                $success_message = "Account created successfully! Please login with your credentials.";
            }
        } catch (PDOException $e) {
            $error_message = "Registration error. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo SITE_NAME; ?></title>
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
        .gradient-text {
            background: linear-gradient(45deg, #ffd700, #ffed4e, #fbbf24);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .login-form {
            transition: all 0.3s ease;
        }
        .login-form.active {
            display: block;
        }
        .login-form.inactive {
            display: none;
        }
        .input-field {
            transition: all 0.3s ease;
        }
        .input-field:focus {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 215, 0, 0.3);
        }
        .saudi-pattern {
            background-image: 
                radial-gradient(circle at 25px 25px, rgba(255, 215, 0, 0.1) 2px, transparent 2px),
                radial-gradient(circle at 75px 75px, rgba(255, 215, 0, 0.1) 2px, transparent 2px);
            background-size: 100px 100px;
        }
    </style>
</head>
<body class="vintage-bg min-h-screen">
    
    <?php include 'includes/header.php'; ?>

    <!-- Login/Register Container -->
    <section class="py-20 min-h-screen flex items-center">
        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="glass-effect rounded-3xl p-8 saudi-pattern relative overflow-hidden">
                
                <!-- Decorative Elements -->
                <div class="absolute top-0 right-0 w-32 h-32 opacity-10">
                    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                        <path d="M50,10 L60,30 L80,30 L65,45 L70,65 L50,55 L30,65 L35,45 L20,30 L40,30 Z" fill="gold"/>
                    </svg>
                </div>
                
                <!-- Tab Navigation -->
                <div class="flex mb-8 bg-black bg-opacity-20 rounded-2xl p-1">
                    <button class="tab-btn flex-1 py-3 px-4 rounded-xl text-white font-semibold transition active" data-tab="login">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </button>
                    <button class="tab-btn flex-1 py-3 px-4 rounded-xl text-white font-semibold transition" data-tab="register">
                        <i class="fas fa-user-plus mr-2"></i>Register
                    </button>
                </div>

                <!-- Success/Error Messages -->
                <?php if ($error_message): ?>
                    <div class="mb-6 p-4 bg-red-500 bg-opacity-20 border border-red-500 rounded-lg">
                        <p class="text-red-200 text-sm flex items-center">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <?php echo htmlspecialchars($error_message); ?>
                        </p>
                    </div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="mb-6 p-4 bg-green-500 bg-opacity-20 border border-green-500 rounded-lg">
                        <p class="text-green-200 text-sm flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <?php echo htmlspecialchars($success_message); ?>
                        </p>
                    </div>
                <?php endif; ?>

                <!-- Login Form -->
                <div id="login-form" class="login-form active">
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold gradient-text mb-2">Welcome Back</h2>
                        <p class="text-white opacity-90">Sign in to your account</p>
                    </div>

                    <form method="POST" action="" class="space-y-6">
                        <div>
                            <label class="block text-white font-semibold mb-2">
                                <i class="fas fa-envelope mr-2 text-yellow-400"></i>Email Address
                            </label>
                            <input type="email" name="email" required
                                   class="input-field w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-20"
                                   placeholder="Enter your email">
                        </div>

                        <div>
                            <label class="block text-white font-semibold mb-2">
                                <i class="fas fa-lock mr-2 text-yellow-400"></i>Password
                            </label>
                            <div class="relative">
                                <input type="password" name="password" id="loginPassword" required
                                       class="input-field w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-20"
                                       placeholder="Enter your password">
                                <button type="button" class="absolute right-3 top-3 text-gray-300 hover:text-white" onclick="togglePassword('loginPassword')">
                                    <i class="fas fa-eye" id="loginPasswordIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="flex items-center text-white opacity-90">
                                <input type="checkbox" class="mr-2 rounded">
                                <span class="text-sm">Remember me</span>
                            </label>
                            <a href="forgot-password.php" class="text-yellow-400 hover:text-yellow-300 text-sm font-semibold">
                                Forgot Password?
                            </a>
                        </div>

                        <button type="submit" name="login" 
                                class="w-full bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-black font-bold py-3 px-4 rounded-lg transition transform hover:scale-105">
                            <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                        </button>
                    </form>

                    <div class="mt-8 text-center">
                        <div class="flex items-center justify-center mb-4">
                            <div class="border-t border-white border-opacity-30 flex-grow"></div>
                            <span class="px-3 text-white opacity-60 text-sm">Or continue with</span>
                            <div class="border-t border-white border-opacity-30 flex-grow"></div>
                        </div>
                        
                        <div class="flex space-x-4">
                            <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition">
                                <i class="fab fa-facebook-f mr-2"></i>Facebook
                            </button>
                            <button class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg transition">
                                <i class="fab fa-google mr-2"></i>Google
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Register Form -->
                <div id="register-form" class="login-form inactive">
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold gradient-text mb-2">Join Le Prestige</h2>
                        <p class="text-white opacity-90">Create your account</p>
                    </div>

                    <form method="POST" action="" class="space-y-6">
                        <div>
                            <label class="block text-white font-semibold mb-2">
                                <i class="fas fa-user mr-2 text-yellow-400"></i>First Name
                            </label>
                            <input type="text" name="reg_first_name" required
                                   class="input-field w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-20"
                                   placeholder="Enter your first name">
                        </div>

                        <div>
                            <label class="block text-white font-semibold mb-2">
                                <i class="fas fa-user mr-2 text-yellow-400"></i>Last Name
                            </label>
                            <input type="text" name="reg_last_name" required
                                   class="input-field w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-20"
                                   placeholder="Enter your last name">
                        </div>

                        <div>
                            <label class="block text-white font-semibold mb-2">
                                <i class="fas fa-envelope mr-2 text-yellow-400"></i>Email Address
                            </label>
                            <input type="email" name="reg_email" required
                                   class="input-field w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-20"
                                   placeholder="Enter your email">
                        </div>

                        <div>
                            <label class="block text-white font-semibold mb-2">
                                <i class="fas fa-phone mr-2 text-yellow-400"></i>Phone Number
                            </label>
                            <input type="tel" name="phone"
                                   class="input-field w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-20"
                                   placeholder="Enter your phone number">
                        </div>

                        <div>
                            <label class="block text-white font-semibold mb-2">
                                <i class="fas fa-lock mr-2 text-yellow-400"></i>Password
                            </label>
                            <div class="relative">
                                <input type="password" name="reg_password" id="regPassword" required
                                       class="input-field w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-20"
                                       placeholder="Create a password">
                                <button type="button" class="absolute right-3 top-3 text-gray-300 hover:text-white" onclick="togglePassword('regPassword')">
                                    <i class="fas fa-eye" id="regPasswordIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-white font-semibold mb-2">
                                <i class="fas fa-lock mr-2 text-yellow-400"></i>Confirm Password
                            </label>
                            <div class="relative">
                                <input type="password" name="confirm_password" id="confirmPassword" required
                                       class="input-field w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-20"
                                       placeholder="Confirm your password">
                                <button type="button" class="absolute right-3 top-3 text-gray-300 hover:text-white" onclick="togglePassword('confirmPassword')">
                                    <i class="fas fa-eye" id="confirmPasswordIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="terms" required class="mr-2 rounded">
                            <label for="terms" class="text-white opacity-90 text-sm">
                                I agree to the <a href="terms.php" class="text-yellow-400 hover:text-yellow-300">Terms & Conditions</a> 
                                and <a href="privacy.php" class="text-yellow-400 hover:text-yellow-300">Privacy Policy</a>
                            </label>
                        </div>

                        <button type="submit" name="register" 
                                class="w-full bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-black font-bold py-3 px-4 rounded-lg transition transform hover:scale-105">
                            <i class="fas fa-user-plus mr-2"></i>Create Account
                        </button>
                    </form>
                </div>
            </div>

            <!-- Quick Access Links -->
            <div class="mt-8 text-center">
                <div class="glass-effect rounded-2xl p-6">
                    <h3 class="text-white font-semibold mb-4">Quick Access</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="stores.php" class="bg-white bg-opacity-10 hover:bg-opacity-20 text-white py-2 px-4 rounded-lg transition text-sm">
                            <i class="fas fa-shopping-bag mr-2"></i>Browse Stores
                        </a>
                        <a href="events.php" class="bg-white bg-opacity-10 hover:bg-opacity-20 text-white py-2 px-4 rounded-lg transition text-sm">
                            <i class="fas fa-calendar mr-2"></i>View Events
                        </a>
                        <a href="map.php" class="bg-white bg-opacity-10 hover:bg-opacity-20 text-white py-2 px-4 rounded-lg transition text-sm">
                            <i class="fas fa-map mr-2"></i>Mall Map
                        </a>
                        <a href="about.php" class="bg-white bg-opacity-10 hover:bg-opacity-20 text-white py-2 px-4 rounded-lg transition text-sm">
                            <i class="fas fa-info-circle mr-2"></i>About Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
        // Tab switching functionality
        const tabBtns = document.querySelectorAll('.tab-btn');
        const loginForm = document.getElementById('login-form');
        const registerForm = document.getElementById('register-form');

        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const tab = btn.getAttribute('data-tab');
                
                // Remove active class from all tabs
                tabBtns.forEach(b => {
                    b.classList.remove('active', 'bg-yellow-500', 'text-black');
                    b.classList.add('text-white');
                });
                
                // Add active class to clicked tab
                btn.classList.add('active', 'bg-yellow-500', 'text-black');
                btn.classList.remove('text-white');
                
                // Show appropriate form
                if (tab === 'login') {
                    loginForm.classList.remove('inactive');
                    loginForm.classList.add('active');
                    registerForm.classList.remove('active');
                    registerForm.classList.add('inactive');
                } else {
                    registerForm.classList.remove('inactive');
                    registerForm.classList.add('active');
                    loginForm.classList.remove('active');
                    loginForm.classList.add('inactive');
                }
            });
        });

        // Password visibility toggle
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(inputId + 'Icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const registerForm = document.querySelector('#register-form form');
            const password = document.querySelector('input[name="reg_password"]');
            const confirmPassword = document.querySelector('input[name="confirm_password"]');
            
            function validatePassword() {
                if (password.value !== confirmPassword.value) {
                    confirmPassword.setCustomValidity("Passwords don't match");
                } else {
                    confirmPassword.setCustomValidity('');
                }
            }
            
            password.addEventListener('input', validatePassword);
            confirmPassword.addEventListener('input', validatePassword);
        });

        // Initialize default active tab
        document.querySelector('.tab-btn[data-tab="login"]').classList.add('bg-yellow-500', 'text-black');
    </script>

</body>
</html>