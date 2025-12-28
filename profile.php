<?php
session_start();
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    header("Location: login.php?redirect=profile.php");
    exit();
}

$message = '';
$error = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $phone = trim($_POST['phone']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($first_name) || empty($last_name)) {
        $error = "First name and last name are required.";
    } else {
        try {
            // Update basic info
            $stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, phone = ? WHERE id = ?");
            $stmt->execute([$first_name, $last_name, $phone, $_SESSION['user_id']]);
            
            // Update password if provided
            if (!empty($current_password) && !empty($new_password)) {
                // Verify current password
                $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch();
                
                if (!password_verify($current_password, $user['password'])) {
                    $error = "Current password is incorrect.";
                } elseif ($new_password !== $confirm_password) {
                    $error = "New passwords do not match.";
                } elseif (strlen($new_password) < 6) {
                    $error = "New password must be at least 6 characters long.";
                } else {
                    // Update password
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$hashed_password, $_SESSION['user_id']]);
                }
            }
            
            if (empty($error)) {
                $_SESSION['user_name'] = $first_name . ' ' . $last_name;
                $message = "Profile updated successfully!";
            }
        } catch (PDOException $e) {
            $error = "Update failed. Please try again.";
        }
    }
}

// Get current user data
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    $error = "Failed to load user data.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - <?php echo SITE_NAME; ?></title>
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
    </style>
</head>
<body class="vintage-bg min-h-screen">
    
    <?php include 'includes/header.php'; ?>

    <!-- Profile Container -->
    <section class="py-20 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Page Header -->
            <div class="text-center mb-12">
                <div class="glass-effect rounded-3xl p-8">
                    <h1 class="text-4xl font-bold gradient-text mb-4">My Profile</h1>
                    <p class="text-white opacity-90">Manage your account settings and preferences</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Profile Sidebar -->
                <div class="lg:col-span-1">
                    <div class="glass-effect rounded-2xl p-6">
                        <div class="text-center mb-6">
                            <div class="w-24 h-24 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-user text-3xl text-black"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h3>
                            <p class="text-gray-300 text-sm"><?php echo htmlspecialchars($user['email']); ?></p>
                            <div class="mt-2">
                                <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full">
                                    Active Member
                                </span>
                            </div>
                        </div>
                        
                        <!-- Account Stats -->
                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-3 bg-white bg-opacity-10 rounded-lg">
                                <span class="text-white text-sm">Member Since</span>
                                <span class="text-yellow-400 text-sm font-semibold">
                                    <?php echo date('M Y', strtotime($user['created_at'])); ?>
                                </span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-white bg-opacity-10 rounded-lg">
                                <span class="text-white text-sm">Last Login</span>
                                <span class="text-yellow-400 text-sm font-semibold">
                                    <?php echo $user['last_login'] ? date('M d, Y', strtotime($user['last_login'])) : 'Never'; ?>
                                </span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-white bg-opacity-10 rounded-lg">
                                <span class="text-white text-sm">Account Status</span>
                                <span class="text-green-400 text-sm font-semibold capitalize">
                                    <?php echo ucfirst($user['status']); ?>
                                </span>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="mt-6 space-y-2">
                            <a href="logout.php" class="w-full bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-lg transition text-sm flex items-center">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Profile Form -->
                <div class="lg:col-span-2">
                    <div class="glass-effect rounded-2xl p-8">
                        
                        <!-- Messages -->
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
                            
                            <!-- Basic Information -->
                            <div>
                                <h3 class="text-xl font-bold text-white mb-4">Basic Information</h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-white font-semibold mb-2">
                                            <i class="fas fa-user mr-2 text-yellow-400"></i>First Name
                                        </label>
                                        <input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required
                                               class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-20">
                                    </div>

                                    <div>
                                        <label class="block text-white font-semibold mb-2">
                                            <i class="fas fa-user mr-2 text-yellow-400"></i>Last Name
                                        </label>
                                        <input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required
                                               class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-20">
                                    </div>

                                    <div>
                                        <label class="block text-white font-semibold mb-2">
                                            <i class="fas fa-envelope mr-2 text-yellow-400"></i>Email Address
                                        </label>
                                        <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled
                                               class="w-full px-4 py-3 rounded-lg bg-gray-600 bg-opacity-50 text-gray-300 border border-gray-500">
                                        <p class="text-gray-400 text-xs mt-1">Email cannot be changed</p>
                                    </div>

                                    <div>
                                        <label class="block text-white font-semibold mb-2">
                                            <i class="fas fa-phone mr-2 text-yellow-400"></i>Phone Number
                                        </label>
                                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                                               class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-20"
                                               placeholder="Enter your phone number">
                                    </div>
                                </div>
                            </div>

                            <!-- Password Change -->
                            <div>
                                <h3 class="text-xl font-bold text-white mb-4">Change Password</h3>
                                <p class="text-gray-300 text-sm mb-4">Leave blank if you don't want to change your password</p>
                                
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-white font-semibold mb-2">
                                            <i class="fas fa-lock mr-2 text-yellow-400"></i>Current Password
                                        </label>
                                        <input type="password" name="current_password"
                                               class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-20"
                                               placeholder="Enter your current password">
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-white font-semibold mb-2">
                                                <i class="fas fa-key mr-2 text-yellow-400"></i>New Password
                                            </label>
                                            <input type="password" name="new_password"
                                                   class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-20"
                                                   placeholder="Enter new password">
                                        </div>

                                        <div>
                                            <label class="block text-white font-semibold mb-2">
                                                <i class="fas fa-key mr-2 text-yellow-400"></i>Confirm Password
                                            </label>
                                            <input type="password" name="confirm_password"
                                                   class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 focus:bg-opacity-20"
                                                   placeholder="Confirm new password">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="flex justify-end space-x-4">
                                <a href="index.php" class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition">
                                    Cancel
                                </a>
                                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-black font-semibold rounded-lg transition transform hover:scale-105">
                                    <i class="fas fa-save mr-2"></i>Update Profile
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>