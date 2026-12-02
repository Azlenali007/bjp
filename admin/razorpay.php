<?php
require_once __DIR__ . '/../includes/admin-header.php';

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $key_id = sanitize($_POST['razorpay_key_id'] ?? '');
    $key_secret = sanitize($_POST['razorpay_key_secret'] ?? '');
    $test_mode = isset($_POST['test_mode']) ? '1' : '0';

    $pdo->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = 'razorpay_key_id'")->execute([$key_id]);
    $pdo->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = 'razorpay_key_secret'")->execute([$key_secret]);
    $pdo->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = 'test_mode'")->execute([$test_mode]);
    $success = 'Razorpay gateway settings updated successfully.';
}

$razorpay_key_id = get_setting('razorpay_key_id', '');
$razorpay_key_secret = get_setting('razorpay_key_secret', '');
$test_mode = get_setting('test_mode', '1') == '1';
?>

<?php if (!empty($success)): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 text-green-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<div class="bg-white rounded-3xl shadow-sm border p-8 max-w-2xl">
    <h3 class="text-xl font-bold text-gray-900 mb-6">Razorpay Payment Gateway Settings</h3>
    <form method="POST" class="space-y-6">
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Razorpay Key ID</label>
            <input type="text" name="razorpay_key_id" value="<?php echo htmlspecialchars($razorpay_key_id); ?>" required class="w-full px-4 py-3 border rounded-xl text-sm font-mono">
        </div>
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Razorpay Key Secret</label>
            <input type="password" name="razorpay_key_secret" value="<?php echo htmlspecialchars($razorpay_key_secret); ?>" required class="w-full px-4 py-3 border rounded-xl text-sm font-mono">
        </div>
        <div>
            <label class="flex items-center gap-3">
                <input type="checkbox" name="test_mode" value="1" <?php echo $test_mode ? 'checked' : ''; ?> class="w-5 h-5 text-indigo-600 rounded">
                <span class="font-bold text-gray-800 text-sm">Enable Test Mode (सैंडबॉक्स मोड)</span>
            </label>
        </div>
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-xl shadow">Save Gateway Settings</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
