<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : 'Admin Panel - ' . SITE_NAME; ?></title>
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
        .sidebar {
          backdrop-filter: blur(18px);
          background: linear-gradient(135deg, #1e293b 80%, #fbbf24 100%);
          border-right: 2px solid #fbbf24;
          box-shadow: 2px 0 16px 0 rgba(31, 38, 135, 0.12);
        }
    </style>
</head>
<body class="vintage-bg min-h-screen">
    
    <!-- Sidebar -->
    <div class="fixed left-0 top-0 w-64 h-full sidebar z-40">
        <div class="p-6">
            <div class="text-center mb-8">
                <i class="fas fa-crown text-yellow-400 text-3xl mb-3"></i>
                <h2 class="text-xl font-bold text-white"><?php echo SITE_NAME; ?></h2>
                <p class="text-white opacity-70 text-sm">Admin Panel</p>
            </div>

            <nav class="space-y-2">
                <a href="dashboard.php" class="flex items-center px-4 py-3 text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'bg-yellow-500 bg-opacity-20' : 'hover:bg-white hover:bg-opacity-10'; ?> rounded-lg transition">
                    <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                </a>
                <a href="stores.php" class="flex items-center px-4 py-3 text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'stores.php') ? 'bg-yellow-500 bg-opacity-20' : 'hover:bg-white hover:bg-opacity-10'; ?> rounded-lg transition">
                    <i class="fas fa-store mr-3"></i>Manage Stores
                </a>
                <a href="categories.php" class="flex items-center px-4 py-3 text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'categories.php') ? 'bg-yellow-500 bg-opacity-20' : 'hover:bg-white hover:bg-opacity-10'; ?> rounded-lg transition">
                    <i class="fas fa-tags mr-3"></i>Categories
                </a>
                <a href="events.php" class="flex items-center px-4 py-3 text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'events.php') ? 'bg-yellow-500 bg-opacity-20' : 'hover:bg-white hover:bg-opacity-10'; ?> rounded-lg transition">
                    <i class="fas fa-calendar mr-3"></i>Events
                </a>
                <a href="offers.php" class="flex items-center px-4 py-3 text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'offers.php') ? 'bg-yellow-500 bg-opacity-20' : 'hover:bg-white hover:bg-opacity-10'; ?> rounded-lg transition">
                    <i class="fas fa-percent mr-3"></i>Offers
                </a>
                <a href="gallery.php" class="flex items-center px-4 py-3 text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'gallery.php') ? 'bg-yellow-500 bg-opacity-20' : 'hover:bg-white hover:bg-opacity-10'; ?> rounded-lg transition">
                    <i class="fas fa-images mr-3"></i>Gallery
                </a>
                <a href="messages.php" class="flex items-center px-4 py-3 text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'messages.php') ? 'bg-yellow-500 bg-opacity-20' : 'hover:bg-white hover:bg-opacity-10'; ?> rounded-lg transition">
                    <i class="fas fa-envelope mr-3"></i>Messages
                </a>
                <a href="admin_management.php" class="flex items-center px-4 py-3 text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'admin_management.php') ? 'bg-yellow-500 bg-opacity-20' : 'hover:bg-white hover:bg-opacity-10'; ?> rounded-lg transition">
                    <i class="fas fa-users-cog mr-3"></i>Admin Management
                </a>
                <a href="settings.php" class="flex items-center px-4 py-3 text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'settings.php') ? 'bg-yellow-500 bg-opacity-20' : 'hover:bg-white hover:bg-opacity-10'; ?> rounded-lg transition">
                    <i class="fas fa-cog mr-3"></i>Settings
                </a>
            </nav>

            <div class="mt-8 pt-8 border-t border-white border-opacity-20">
                <div class="text-white text-sm opacity-70 mb-4">
                    <i class="fas fa-user-circle mr-2"></i>
                    Welcome, <?php echo $_SESSION['admin_username'] ?? 'Admin'; ?>
                </div>
                <a href="?logout=true" class="flex items-center px-4 py-2 text-red-300 hover:bg-red-500 hover:bg-opacity-20 rounded-lg transition text-sm mt-2">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="ml-64 p-8">
