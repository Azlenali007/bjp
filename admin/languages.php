<?php
require_once __DIR__ . '/../includes/admin-header.php';

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hindi_enabled = isset($_POST['hindi_enabled']) ? '1' : '0';
    $english_enabled = isset($_POST['english_enabled']) ? '1' : '0';
    $default_language = sanitize($_POST['default_language'] ?? 'hi');

    $pdo->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = 'hindi_enabled'")->execute([$hindi_enabled]);
    $pdo->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = 'english_enabled'")->execute([$english_enabled]);
    $pdo->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = 'default_language'")->execute([$default_language]);
    $success = 'Language settings updated successfully.';
}

$hindi_enabled = get_setting('hindi_enabled', '1') == '1';
$english_enabled = get_setting('english_enabled', '1') == '1';
$default_lang = get_setting('default_language', 'hi');
?>

<?php if (!empty($success)): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 text-green-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<div class="bg-white rounded-3xl shadow-sm border p-8 max-w-2xl">
    <h3 class="text-xl font-bold text-gray-900 mb-6">Language & Multilingual Settings</h3>
    <form method="POST" class="space-y-6">
        <div class="space-y-4">
            <label class="flex items-center gap-3">
                <input type="checkbox" name="hindi_enabled" value="1" <?php echo $hindi_enabled ? 'checked' : ''; ?> class="w-5 h-5 text-indigo-600 rounded">
                <span class="font-bold text-gray-800 text-base">Enable Hindi Language (हिन्दी)</span>
            </label>
            <label class="flex items-center gap-3">
                <input type="checkbox" name="english_enabled" value="1" <?php echo $english_enabled ? 'checked' : ''; ?> class="w-5 h-5 text-indigo-600 rounded">
                <span class="font-bold text-gray-800 text-base">Enable English Language</span>
            </label>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Default Language</label>
            <select name="default_language" class="w-full px-4 py-3 border rounded-xl">
                <option value="hi" <?php echo $default_lang === 'hi' ? 'selected' : ''; ?>>Hindi (हिन्दी)</option>
                <option value="en" <?php echo $default_lang === 'en' ? 'selected' : ''; ?>>English</option>
            </select>
        </div>

        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-xl shadow">Save Language Settings</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
