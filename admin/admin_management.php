<?php
session_start();
include '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Get current admin info
$stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$current_admin = $stmt->fetch(PDO::FETCH_ASSOC);

// Only super_admin can manage other admins
if ($current_admin['role'] !== 'super_admin') {
    header('Location: dashboard.php?error=access_denied');
    exit();
}

$message = '';
$error = '';

// Handle form submissions
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_admin':
                $username = trim($_POST['username']);
                $password = $_POST['password'];
                $email = trim($_POST['email']);
                $full_name = trim($_POST['full_name']);
                $role = $_POST['role'];
                
                if (empty($username) || empty($password)) {
                    $error = "Username and password are required";
                } else {
                    // Check if username already exists
                    $stmt = $pdo->prepare("SELECT id FROM admin_users WHERE username = ?");
                    $stmt->execute([$username]);
                    
                    if ($stmt->fetch()) {
                        $error = "Username already exists";
                    } else {
                        // Create new admin
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("INSERT INTO admin_users (username, password, email, full_name, role, created_by) VALUES (?, ?, ?, ?, ?, ?)");
                        
                        if ($stmt->execute([$username, $hashed_password, $email, $full_name, $role, $_SESSION['admin_id']])) {
                            $message = "Admin user created successfully";
                        } else {
                            $error = "Failed to create admin user";
                        }
                    }
                }
                break;
                
            case 'update_status':
                $admin_id = $_POST['admin_id'];
                $new_status = $_POST['status'];
                
                // Don't allow disabling self
                if ($admin_id == $_SESSION['admin_id']) {
                    $error = "You cannot change your own status";
                } else {
                    $stmt = $pdo->prepare("UPDATE admin_users SET status = ? WHERE id = ?");
                    if ($stmt->execute([$new_status, $admin_id])) {
                        $message = "Admin status updated successfully";
                    } else {
                        $error = "Failed to update admin status";
                    }
                }
                break;
                
            case 'delete_admin':
                $admin_id = $_POST['admin_id'];
                
                // Don't allow deleting self
                if ($admin_id == $_SESSION['admin_id']) {
                    $error = "You cannot delete your own account";
                } else {
                    $stmt = $pdo->prepare("DELETE FROM admin_users WHERE id = ?");
                    if ($stmt->execute([$admin_id])) {
                        $message = "Admin user deleted successfully";
                    } else {
                        $error = "Failed to delete admin user";
                    }
                }
                break;
        }
    }
}

// Get all admin users
$stmt = $pdo->query("SELECT * FROM admin_users ORDER BY created_at DESC");
$admin_users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Admin Management";
include 'includes/admin_header.php';
?>
                <a href="admin_management.php" class="block py-2 px-4 bg-gray-700">
                    <i class="fas fa-users-cog mr-2"></i> Admin Management
                </a>
                <a href="stores.php" class="block py-2 px-4 hover:bg-gray-700">
                    <i class="fas fa-store mr-2"></i> Stores
                </a>
                <a href="events.php" class="block py-2 px-4 hover:bg-gray-700">
                    <i class="fas fa-calendar mr-2"></i> Events
                </a>
                <a href="messages.php" class="block py-2 px-4 hover:bg-gray-700">
                    <i class="fas fa-envelope mr-2"></i> Messages
                </a>
                <a href="../logout.php" class="block py-2 px-4 hover:bg-gray-700 text-red-300">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="max-w-6xl mx-auto">
                <h1 class="text-3xl font-bold mb-8">Admin User Management</h1>
                
                <?php if ($message): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <!-- Add New Admin Form -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                    <h2 class="text-xl font-bold mb-4">Add New Admin User</h2>
                    <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="hidden" name="action" value="add_admin">
                        
                        <div>
                            <label class="block text-sm font-medium mb-1">Username *</label>
                            <input type="text" name="username" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-1">Password *</label>
                            <input type="password" name="password" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-1">Email</label>
                            <input type="email" name="email" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-1">Full Name</label>
                            <input type="text" name="full_name" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-1">Role</label>
                            <select name="role" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="admin">Admin</option>
                                <option value="moderator">Moderator</option>
                                <option value="super_admin">Super Admin</option>
                            </select>
                        </div>
                        
                        <div class="flex items-end">
                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                                <i class="fas fa-user-plus mr-2"></i>Add Admin
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Admin Users List -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b">
                        <h2 class="text-xl font-bold">Current Admin Users</h2>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">User</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Role</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Last Login</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Created</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($admin_users as $admin): ?>
                                <tr>
                                    <td class="px-6 py-4">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($admin['full_name'] ?: $admin['username']); ?>
                                                <?php if ($admin['id'] == $_SESSION['admin_id']): ?>
                                                    <span class="text-xs text-blue-600">(You)</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="text-sm text-gray-500">@<?php echo htmlspecialchars($admin['username']); ?></div>
                                            <?php if ($admin['email']): ?>
                                                <div class="text-xs text-gray-400"><?php echo htmlspecialchars($admin['email']); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                            <?php echo $admin['role'] === 'super_admin' ? 'bg-purple-100 text-purple-800' : 
                                                     ($admin['role'] === 'admin' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800'); ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $admin['role'])); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                            <?php echo $admin['status'] === 'active' ? 'bg-green-100 text-green-800' : 
                                                     ($admin['status'] === 'inactive' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                            <?php echo ucfirst($admin['status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <?php echo $admin['last_login'] ? date('M j, Y g:i A', strtotime($admin['last_login'])) : 'Never'; ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <?php echo date('M j, Y', strtotime($admin['created_at'])); ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if ($admin['id'] != $_SESSION['admin_id']): ?>
                                            <div class="flex space-x-2">
                                                <!-- Status Toggle -->
                                                <form method="POST" class="inline">
                                                    <input type="hidden" name="action" value="update_status">
                                                    <input type="hidden" name="admin_id" value="<?php echo $admin['id']; ?>">
                                                    <select name="status" onchange="this.form.submit()" class="text-xs border border-gray-300 rounded px-2 py-1">
                                                        <option value="active" <?php echo $admin['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                                        <option value="inactive" <?php echo $admin['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                                        <option value="suspended" <?php echo $admin['status'] === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                                                    </select>
                                                </form>
                                                
                                                <!-- Delete Button -->
                                                <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this admin user?')">
                                                    <input type="hidden" name="action" value="delete_admin">
                                                    <input type="hidden" name="admin_id" value="<?php echo $admin['id']; ?>">
                                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-xs text-gray-500">Current User</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Admin Credentials Info -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-6">
                    <h3 class="text-lg font-semibold text-blue-800 mb-2">Default Admin Credentials</h3>
                    <div class="text-sm text-blue-700">
                        <p><strong>Username:</strong> admin | <strong>Password:</strong> adminPass123!</p>
                        <p><strong>Username:</strong> manager | <strong>Password:</strong> adminPass123!</p>
                        <p class="mt-2 text-xs">⚠️ Change these passwords in production environment</p>
                    </div>
                </div>
            </div>

<?php include 'includes/admin_footer.php'; ?>