<?php
session_start();
include '../config.php';

// Check admin login (simple check, improve as needed)
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Fetch messages from the database
try {
    $stmt = $pdo->query("SELECT * FROM admin_messages ORDER BY created_at DESC");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $messages = [];
    $error = 'Could not fetch messages.';
}

$page_title = "User Messages";
include 'includes/admin_header.php';
?>

    <div class="max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-800 flex items-center">
            <i class="fas fa-envelope-open-text text-yellow-500 mr-3"></i> User Messages
        </h1>
        <?php if (!empty($error)): ?>
            <div class="mb-6 p-4 bg-red-500 bg-opacity-20 border border-red-500 rounded-lg">
                <p class="text-red-700 text-sm flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <?php echo htmlspecialchars($error); ?>
                </p>
            </div>
        <?php endif; ?>
        <div class="bg-white rounded-lg shadow p-6">
            <?php if (empty($messages)): ?>
                <p class="text-gray-600">No messages found.</p>
            <?php else: ?>
                <table class="min-w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-yellow-100">
                            <th class="px-4 py-2 border">#</th>
                            <th class="px-4 py-2 border">Name</th>
                            <th class="px-4 py-2 border">Email</th>
                            <th class="px-4 py-2 border">Subject</th>
                            <th class="px-4 py-2 border">Message</th>
                            <th class="px-4 py-2 border">Received</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                        <tr class="border-b">
                            <td class="px-4 py-2 border text-center"><?php echo $msg['id']; ?></td>
                            <td class="px-4 py-2 border"><?php echo htmlspecialchars($msg['name']); ?></td>
                            <td class="px-4 py-2 border"><?php echo htmlspecialchars($msg['email']); ?></td>
                            <td class="px-4 py-2 border"><?php echo htmlspecialchars($msg['subject']); ?></td>
                            <td class="px-4 py-2 border"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></td>
                            <td class="px-4 py-2 border text-sm text-gray-500"><?php echo $msg['created_at']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        <div class="mt-8">
            <a href="dashboard.php" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded-lg transition">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
        </div>
    </div>

<?php include 'includes/admin_footer.php'; ?>
