<?php
require_once __DIR__ . '/../includes/admin-header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $name_hi = trim($_POST['name_hi'] ?? '');
        $name_en = trim($_POST['name_en'] ?? '');
        $slug = trim($_POST['slug'] ?? strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $name_en)));
        $desc_hi = trim($_POST['description_hi'] ?? '');
        $desc_en = trim($_POST['description_en'] ?? '');
        $display_order = intval($_POST['display_order'] ?? 0);
        $status = isset($_POST['status']) ? 1 : 0;

        $image_path = $_POST['existing_image'] ?? '';

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['image'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $filename = 'cat_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
                $dest_dir = __DIR__ . '/../storage/uploads/';
                if (!is_dir($dest_dir)) @mkdir($dest_dir, 0755, true);
                if (move_uploaded_file($file['tmp_name'], $dest_dir . $filename)) {
                    $image_path = 'storage/uploads/' . $filename;
                }
            }
        }

        if (empty($name_hi) || empty($name_en)) {
            $error = 'Hindi name and English name are required.';
        } else {
            if ($action === 'add') {
                $stmt = $pdo->prepare("INSERT INTO categories (name_hi, name_en, slug, description_hi, description_en, image, display_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name_hi, $name_en, $slug, $desc_hi, $desc_en, $image_path, $display_order, $status]);
                $success = 'Category added successfully.';
            } else {
                $stmt = $pdo->prepare("UPDATE categories SET name_hi = ?, name_en = ?, slug = ?, description_hi = ?, description_en = ?, image = ?, display_order = ?, status = ? WHERE id = ?");
                $stmt->execute([$name_hi, $name_en, $slug, $desc_hi, $desc_en, $image_path, $display_order, $status, $id]);
                $success = 'Category updated successfully.';
            }
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        
        // Check if category has associated card designs
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM card_designs WHERE category_id = ?");
        $stmt_check->execute([$id]);
        $count = $stmt_check->fetchColumn();

        if ($count > 0) {
            $error = 'Cannot delete category because it contains ' . $count . ' card design(s). Please reassign or delete the card designs first.';
        } else {
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->execute([$id]);
            $success = 'Category deleted successfully.';
        }
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY display_order ASC")->fetchAll();
$edit_category = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_category = $stmt->fetch();
}
?>

<?php if (!empty($success)): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 text-green-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 text-red-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Add / Edit Form -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border h-fit">
        <h3 class="text-lg font-bold text-gray-900 mb-4">
            <?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?>
        </h3>
        <form method="POST" enctype="multipart/form-data" class="space-y-4 text-sm">
            <input type="hidden" name="action" value="<?php echo $edit_category ? 'edit' : 'add'; ?>">
            <?php if ($edit_category): ?>
                <input type="hidden" name="id" value="<?php echo $edit_category['id']; ?>">
                <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($edit_category['image'] ?? ''); ?>">
            <?php endif; ?>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Category Name (Hindi)</label>
                <input type="text" name="name_hi" value="<?php echo htmlspecialchars($edit_category['name_hi'] ?? ''); ?>" required class="w-full px-3 py-2 border rounded-xl" placeholder="भारतीय जनता पार्टी">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Category Name (English)</label>
                <input type="text" name="name_en" value="<?php echo htmlspecialchars($edit_category['name_en'] ?? ''); ?>" required class="w-full px-3 py-2 border rounded-xl" placeholder="BJP">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Slug (URL safe)</label>
                <input type="text" name="slug" value="<?php echo htmlspecialchars($edit_category['slug'] ?? ''); ?>" class="w-full px-3 py-2 border rounded-xl" placeholder="bjp">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Description (Hindi / English)</label>
                <textarea name="description_hi" rows="2" class="w-full px-3 py-2 border rounded-xl mb-2" placeholder="वर्णन..."><?php echo htmlspecialchars($edit_category['description_hi'] ?? ''); ?></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Category Image / Logo</label>
                <?php if (!empty($edit_category['image'])): ?>
                    <div class="mb-2">
                        <img src="<?php echo htmlspecialchars(get_image_url($edit_category['image'], true)); ?>" class="w-16 h-16 object-cover rounded-xl border">
                    </div>
                <?php endif; ?>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-gray-500 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-indigo-50 file:text-indigo-700 font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Display Order</label>
                <input type="number" name="display_order" value="<?php echo intval($edit_category['display_order'] ?? 1); ?>" class="w-full px-3 py-2 border rounded-xl">
            </div>
            <div>
                <label class="flex items-center gap-2 text-xs font-bold text-gray-700">
                    <input type="checkbox" name="status" value="1" <?php echo (!isset($edit_category) || ($edit_category['status'] ?? 1) == 1) ? 'checked' : ''; ?> class="rounded text-indigo-600"> Active Status
                </label>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow">
                    <?php echo $edit_category ? 'Update Category' : 'Save Category'; ?>
                </button>
                <?php if ($edit_category): ?>
                    <a href="categories.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 px-4 rounded-xl text-center">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Categories List Table -->
    <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border overflow-hidden">
        <div class="p-6 border-b"><h3 class="text-lg font-bold text-gray-900">All Categories</h3></div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 uppercase text-xs text-gray-700">
                    <tr>
                        <th class="p-4">Image</th>
                        <th class="p-4">Name</th>
                        <th class="p-4">Slug</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($categories as $cat): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4">
                                <?php if (!empty($cat['image'])): ?>
                                    <img src="<?php echo htmlspecialchars(get_image_url($cat['image'], true)); ?>" class="w-12 h-12 object-cover rounded-xl border">
                                <?php else: ?>
                                    <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 font-bold">No Img</div>
                                <?php endif; ?>
                            </td>
                            <td class="p-4">
                                <span class="font-bold text-gray-900 block"><?php echo htmlspecialchars($cat['name_en']); ?></span>
                                <span class="text-xs text-gray-500"><?php echo htmlspecialchars($cat['name_hi']); ?></span>
                            </td>
                            <td class="p-4 font-mono text-xs"><?php echo htmlspecialchars($cat['slug']); ?></td>
                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo ($cat['status'] ?? 1) == 1 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                    <?php echo ($cat['status'] ?? 1) == 1 ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td class="p-4 text-right space-x-2">
                                <a href="categories.php?edit=<?php echo $cat['id']; ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs px-3 py-1.5 rounded-lg shadow">Edit</a>
                                <form method="POST" onsubmit="return confirm('Delete category? Ensure no active cards are linked.');" class="inline">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                                    <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 font-bold text-xs px-3 py-1.5 rounded-lg">Delete</button>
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
