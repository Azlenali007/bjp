<?php
require_once __DIR__ . '/../includes/admin-header.php';

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'razorpay') {
        $key_id = sanitize($_POST['razorpay_key_id'] ?? '');
        $key_secret = sanitize($_POST['razorpay_key_secret'] ?? '');
        $webhook_secret = sanitize($_POST['razorpay_webhook_secret'] ?? '');
        $razorpay_enabled = isset($_POST['razorpay_enabled']) ? '1' : '0';
        $test_mode = isset($_POST['test_mode']) ? '1' : '0';

        $pdo->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = 'razorpay_key_id'")->execute([$key_id]);
        $pdo->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = 'razorpay_key_secret'")->execute([$key_secret]);
        $pdo->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = 'razorpay_webhook_secret'")->execute([$webhook_secret]);
        $pdo->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = 'razorpay_enabled'")->execute([$razorpay_enabled]);
        $pdo->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = 'test_mode'")->execute([$test_mode]);
        $success = 'Razorpay gateway settings updated successfully.';
    } elseif ($action === 'testing') {
        $testing_enabled = isset($_POST['testing_gateway_enabled']) ? '1' : '0';
        $simulate_status = sanitize($_POST['testing_simulate_status'] ?? 'success');

        $pdo->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = 'testing_gateway_enabled'")->execute([$testing_enabled]);
        $pdo->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = 'testing_simulate_status'")->execute([$simulate_status]);
        $success = 'Internal Testing Gateway settings updated successfully.';
    }
}

$razorpay_key_id = get_setting('razorpay_key_id', '');
$razorpay_key_secret = get_setting('razorpay_key_secret', '');
$razorpay_webhook_secret = get_setting('razorpay_webhook_secret', '');
$razorpay_enabled = get_setting('razorpay_enabled', '1') == '1';
$test_mode = get_setting('test_mode', '1') == '1';

$testing_enabled = get_setting('testing_gateway_enabled', '1') == '1';
$testing_simulate_status = get_setting('testing_simulate_status', 'success');

// Fetch test orders count
$test_orders_count = $pdo->query("SELECT COUNT(*) FROM orders WHERE is_test = 1")->fetchColumn();
?>

<?php if (!empty($success)): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 text-green-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Razorpay Gateway Section -->
    <div class="bg-white rounded-3xl shadow-sm border p-8">
        <div class="flex items-center justify-between border-b pb-4 mb-6">
            <h3 class="text-xl font-bold text-gray-900">1. Real Razorpay Gateway</h3>
            <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo $razorpay_enabled ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                <?php echo $razorpay_enabled ? 'Active' : 'Disabled'; ?>
            </span>
        </div>
        <form method="POST" class="space-y-5 text-sm">
            <input type="hidden" name="action" value="razorpay">
            <div>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="razorpay_enabled" value="1" <?php echo $razorpay_enabled ? 'checked' : ''; ?> class="w-5 h-5 text-indigo-600 rounded">
                    <span class="font-bold text-gray-800">Enable Razorpay Real Payments</span>
                </label>
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Razorpay Key ID</label>
                <input type="text" name="razorpay_key_id" value="<?php echo htmlspecialchars($razorpay_key_id); ?>" class="w-full px-4 py-3 border rounded-xl font-mono text-xs">
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Razorpay Key Secret</label>
                <input type="password" name="razorpay_key_secret" value="<?php echo htmlspecialchars($razorpay_key_secret); ?>" class="w-full px-4 py-3 border rounded-xl font-mono text-xs">
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Webhook Secret</label>
                <input type="password" name="razorpay_webhook_secret" value="<?php echo htmlspecialchars($razorpay_webhook_secret); ?>" class="w-full px-4 py-3 border rounded-xl font-mono text-xs">
            </div>
            <div>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="test_mode" value="1" <?php echo $test_mode ? 'checked' : ''; ?> class="w-5 h-5 text-indigo-600 rounded">
                    <span class="font-bold text-gray-800">Enable Test Mode (सैंडबॉक्स मोड)</span>
                </label>
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow">Save Razorpay Settings</button>
        </form>
    </div>

    <!-- Internal Testing Gateway Section -->
    <div class="bg-white rounded-3xl shadow-sm border p-8">
        <div class="flex items-center justify-between border-b pb-4 mb-6">
            <h3 class="text-xl font-bold text-gray-900">2. Internal Testing Gateway</h3>
            <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo $testing_enabled ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                <?php echo $testing_enabled ? 'Active' : 'Disabled'; ?>
            </span>
        </div>
        <form method="POST" class="space-y-5 text-sm">
            <input type="hidden" name="action" value="testing">
            <div>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="testing_gateway_enabled" value="1" <?php echo $testing_enabled ? 'checked' : ''; ?> class="w-5 h-5 text-indigo-600 rounded">
                    <span class="font-bold text-gray-800">Enable Internal Testing Gateway</span>
                </label>
                <span class="text-xs text-gray-500 mt-1 block">Allows testing card layouts and generation without real payment.</span>
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Simulated Payment Outcome</label>
                <select name="testing_simulate_status" class="w-full px-4 py-3 border rounded-xl bg-white">
                    <option value="success" <?php echo $testing_simulate_status === 'success' ? 'selected' : ''; ?>>Simulate Successful Payment (टेस्ट सफलता)</option>
                    <option value="failed" <?php echo $testing_simulate_status === 'failed' ? 'selected' : ''; ?>>Simulate Failed Payment (टेस्ट विफलता)</option>
                    <option value="pending" <?php echo $testing_simulate_status === 'pending' ? 'selected' : ''; ?>>Simulate Pending Payment (लंबित)</option>
                </select>
            </div>
            <div class="bg-slate-50 p-4 rounded-2xl border text-xs text-gray-600 space-y-1">
                <strong>Test Statistics:</strong>
                <div>Total Test Orders Generated: <span class="font-bold text-indigo-600"><?php echo $test_orders_count; ?></span></div>
                <div class="text-gray-400">Test transactions are excluded from real revenue.</div>
            </div>
            <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 rounded-xl shadow">Save Testing Gateway Settings</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
