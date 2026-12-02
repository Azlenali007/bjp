<?php
require_once __DIR__ . '/../includes/admin-header.php';

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if ($key !== 'action') {
            $val = sanitize($value);
            $stmt = $pdo->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = ?");
            $stmt->execute([$val, $key]);
        }
    }
    $success = 'Website settings updated successfully.';
}

$settings = [];
$res = $pdo->query("SELECT * FROM website_settings")->fetchAll();
foreach ($res as $r) {
    $settings[$r['setting_key']] = $r['setting_value'];
}
?>

<?php if (!empty($success)): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 text-green-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<div class="bg-white rounded-3xl shadow-sm border p-8 max-w-3xl">
    <h3 class="text-xl font-bold text-gray-900 mb-6">Website Settings & Contact Configuration</h3>
    <form method="POST" class="space-y-6">
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Website Name</label>
            <input type="text" name="site_name" value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>" required class="w-full px-4 py-3 border rounded-xl text-sm">
        </div>
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Website Tagline (Hindi)</label>
            <input type="text" name="site_tagline" value="<?php echo htmlspecialchars($settings['site_tagline'] ?? ''); ?>" required class="w-full px-4 py-3 border rounded-xl text-sm">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">WhatsApp Number</label>
                <input type="text" name="whatsapp_number" value="<?php echo htmlspecialchars($settings['whatsapp_number'] ?? ''); ?>" required class="w-full px-4 py-3 border rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Contact Email</label>
                <input type="email" name="contact_email" value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>" required class="w-full px-4 py-3 border rounded-xl text-sm">
            </div>
        </div>
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-xl shadow">Save Settings</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
