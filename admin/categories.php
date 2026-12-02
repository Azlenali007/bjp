<?php
require_once __DIR__ . '/../includes/admin-header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name_hi = trim($_POST['name_hi'] ?? '');
        $name_en = trim($_POST['name_en'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $desc_hi = trim($_POST['description_hi'] ?? '');
        $desc_en = trim($_POST['description_en'] ?? '');
        $display_order = intval($_POST['display_order'] ?? 0);

        if (empty($name_hi) || empty($name_en) || empty($slug)) {
            $error = 'Hindi name, English name, and Slug are required.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO categories (name_hi, name_en, slug, description_hi, description_en, display_order) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name_hi, $name_en, $slug, $desc_hi, $desc_en, $display_order]);
            $success = 'Category added successfully.';
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        $success = 'Category deleted successfully.';
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY display_order ASC")->fetchAll();
?>

<?php if (!empty($success)): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 text-green-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 text-red-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="bg-white p-6 rounded-3xl shadow-sm border h-fit">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Add New Category</h3>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="add">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Name (Hindi)</label>
                <input type="text" name="name_hi" required class="w-full px-3 py-2 border rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Name (English)</label>
                <input type="text" name="name_en" required class="w-full px-3 py-2 border rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Slug (URL safe)</label>
                <input type="text" name="slug" required class="w-full px-3 py-2 border rounded-xl text-sm" placeholder="bjp, congress, etc.">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Display Order</label>
                <input type="number" name="display_order" value="1" class="w-full px-3 py-2 border rounded-xl text-sm">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-xl text-sm shadow">Add Category</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border overflow-hidden">
        <div class="p-6 border-b"><h3 class="text-lg font-bold text-gray-900">All Categories</h3></div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 uppercase text-xs text-gray-700">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Name (Hi / En)</th>
                        <th class="p-4">Slug</th>
                        <th class="p-4">Order</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($categories as $cat): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 font-bold text-gray-900"><?php echo $cat['id']; ?></td>
                            <td class="p-4 font-semibold text-gray-900"><?php echo htmlspecialchars($cat['name_hi']); ?> / <?php echo htmlspecialchars($cat['name_en']); ?></td>
                            <td class="p-4 font-mono text-xs"><?php echo htmlspecialchars($cat['slug']); ?></td>
                            <td class="p-4"><?php echo $cat['display_order']; ?></td>
                            <td class="p-4 text-right">
                                <form method="POST" onsubmit="return confirm('Delete category?');" class="inline">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-bold text-xs bg-red-50 px-3 py-1.5 rounded-lg">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
