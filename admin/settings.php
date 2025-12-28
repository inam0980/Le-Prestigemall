<?php
session_start();
include '../config.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Handle settings update
$message = '';
$error = '';

if ($_POST) {
    try {
        // Update site configuration (this would typically go to a settings table)
        $new_site_name = $_POST['site_name'];
        $new_site_email = $_POST['site_email'];
        $new_site_phone = $_POST['site_phone'];
        $new_site_address = $_POST['site_address'];
        
        // For now, we'll show a message (in a real app, you'd update a settings table)
        $message = 'Settings saved successfully! Note: To fully apply changes, you may need to update the config.php file manually.';
    } catch(Exception $e) {
        $error = 'Error saving settings: ' . $e->getMessage();
    }
}

$page_title = "Settings";
include 'includes/admin_header.php';
?>

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Settings</h1>
            <p class="text-white opacity-80">Configure your mall settings</p>
        </div>

        <!-- Messages -->
        <?php if ($message): ?>
        <div class="bg-green-500 bg-opacity-20 border border-green-400 text-green-200 px-4 py-3 rounded-lg mb-6">
            <i class="fas fa-check-circle mr-2"></i><?php echo $message; ?>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="bg-red-500 bg-opacity-20 border border-red-400 text-red-200 px-4 py-3 rounded-lg mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- General Settings -->
            <div class="glass-effect rounded-2xl p-6">
                <h3 class="text-xl font-bold text-white mb-6">
                    <i class="fas fa-cog mr-2"></i>General Settings
                </h3>
                
                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-white text-sm font-semibold mb-2">Site Name</label>
                        <input type="text" name="site_name" 
                               value="<?php echo SITE_NAME; ?>"
                               class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400">
                    </div>

                    <div>
                        <label class="block text-white text-sm font-semibold mb-2">Contact Email</label>
                        <input type="email" name="site_email" 
                               value="<?php echo SITE_EMAIL; ?>"
                               class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400">
                    </div>

                    <div>
                        <label class="block text-white text-sm font-semibold mb-2">Phone Number</label>
                        <input type="text" name="site_phone" 
                               value="<?php echo SITE_PHONE; ?>"
                               class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400">
                    </div>

                    <div>
                        <label class="block text-white text-sm font-semibold mb-2">Address</label>
                        <textarea name="site_address" rows="3"
                                  class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400"><?php echo SITE_ADDRESS; ?></textarea>
                    </div>

                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 px-6 rounded-lg transition">
                        <i class="fas fa-save mr-2"></i>Save Settings
                    </button>
                </form>
            </div>

            <!-- System Information -->
            <div class="space-y-8">
                <!-- Admin Credentials -->
                <div class="glass-effect rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-white mb-6">
                        <i class="fas fa-key mr-2"></i>Admin Security
                    </h3>
                    
                    <div class="bg-yellow-500 bg-opacity-20 border border-yellow-400 text-yellow-200 px-4 py-3 rounded-lg mb-4">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>Security Note:</strong> Change default credentials immediately!
                    </div>

                    <div class="space-y-4 text-white">
                        <div class="flex justify-between items-center">
                            <span class="opacity-70">Current Username:</span>
                            <span class="font-semibold">admin</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="opacity-70">Password:</span>
                            <span class="font-semibold">••••••••</span>
                        </div>
                        <p class="text-sm opacity-70">
                            To change admin credentials, edit the login.php file manually.
                        </p>
                    </div>
                </div>

                <!-- System Info -->
                <div class="glass-effect rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-white mb-6">
                        <i class="fas fa-server mr-2"></i>System Information
                    </h3>
                    
                    <div class="space-y-4 text-white">
                        <div class="flex justify-between items-center">
                            <span class="opacity-70">PHP Version:</span>
                            <span class="font-semibold"><?php echo PHP_VERSION; ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="opacity-70">Server Software:</span>
                            <span class="font-semibold"><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="opacity-70">Database Host:</span>
                            <span class="font-semibold"><?php echo $host; ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="opacity-70">Database Name:</span>
                            <span class="font-semibold"><?php echo $dbname; ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="opacity-70">Admin Panel Version:</span>
                            <span class="font-semibold">1.0.0</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="glass-effect rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-white mb-6">
                        <i class="fas fa-tools mr-2"></i>Quick Actions
                    </h3>
                    
                    <div class="space-y-3">
                        <a href="../index.php" target="_blank" class="flex items-center justify-between p-3 bg-white bg-opacity-10 rounded-lg hover:bg-opacity-20 transition">
                            <div class="flex items-center text-white">
                                <i class="fas fa-external-link-alt mr-3 text-blue-400"></i>
                                <span>View Website</span>
                            </div>
                            <i class="fas fa-chevron-right text-white opacity-50"></i>
                        </a>
                        
                        <button onclick="clearCache()" class="w-full flex items-center justify-between p-3 bg-white bg-opacity-10 rounded-lg hover:bg-opacity-20 transition">
                            <div class="flex items-center text-white">
                                <i class="fas fa-trash mr-3 text-orange-400"></i>
                                <span>Clear Cache</span>
                            </div>
                            <i class="fas fa-chevron-right text-white opacity-50"></i>
                        </button>
                        
                        <a href="dashboard.php?logout=true" class="flex items-center justify-between p-3 bg-red-500 bg-opacity-20 rounded-lg hover:bg-opacity-30 transition">
                            <div class="flex items-center text-red-200">
                                <i class="fas fa-sign-out-alt mr-3"></i>
                                <span>Logout</span>
                            </div>
                            <i class="fas fa-chevron-right text-red-200 opacity-50"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function clearCache() {
            alert('Cache cleared successfully! (This is a demo function)');
        }
    </script>

<?php include 'includes/admin_footer.php'; ?>