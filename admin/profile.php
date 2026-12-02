<?php
require_once __DIR__ . '/../includes/admin-header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $new_pass = trim($_POST['new_password'] ?? '');

    if (empty($name) || empty($email)) {
        $error = 'Name and Email are required.';
    } else {
        if (!empty($new_pass)) {
            $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE admins SET name = ?, email = ?, password = ? WHERE id = ?");
            $stmt->execute([$name, $email, $hashed, $admin['id']]);
        } else {
            $stmt = $pdo->prepare("UPDATE admins SET name = ?, email = ? WHERE id = ?");
            $stmt->execute([$name, $email, $admin['id']]);
        }
        $success = 'Admin profile updated successfully.';
        $admin = get_current_admin();
    }
}
?>

<?php if (!empty($success)): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 text-green-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 text-red-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="bg-white rounded-3xl shadow-sm border p-8 max-w-2xl">
    <h3 class="text-xl font-bold text-gray-900 mb-6">Admin Profile & Password</h3>
    <form method="POST" class="space-y-6">
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Admin Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($admin['name']); ?>" required class="w-full px-4 py-3 border rounded-xl text-sm">
        </div>
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Admin Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" required class="w-full px-4 py-3 border rounded-xl text-sm">
        </div>
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">New Password (leave blank to keep current)</label>
            <input type="password" name="new_password" placeholder="••••••••" class="w-full px-4 py-3 border rounded-xl text-sm">
        </div>
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-xl shadow">Update Profile</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
