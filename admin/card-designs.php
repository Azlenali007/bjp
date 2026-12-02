<?php
require_once __DIR__ . '/../includes/admin-header.php';

$success = '';
$error = '';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        if ($action === 'add') {
            $category_id = intval($_POST['category_id'] ?? 0);
            $title_hi = trim($_POST['title_hi'] ?? '');
            $title_en = trim($_POST['title_en'] ?? '');
            $price = floatval($_POST['price'] ?? 99.00);
            $is_popular = isset($_POST['is_popular']) ? 1 : 0;
            $is_new = isset($_POST['is_new']) ? 1 : 0;

            $bg_image = 'assets/images/cards/bjp_default.png';
            $thumb = 'assets/images/cards/bjp_default_thumb.png';

            if (isset($_FILES['background_image']) && $_FILES['background_image']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['background_image'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $filename = 'card_bg_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
                    $dest_dir = __DIR__ . '/../storage/uploads/';
                    if (!is_dir($dest_dir)) @mkdir($dest_dir, 0755, true);
                    if (move_uploaded_file($file['tmp_name'], $dest_dir . $filename)) {
                        $bg_image = 'storage/uploads/' . $filename;
                        $thumb = 'storage/uploads/' . $filename;
                    }
                }
            }

            if ($category_id > 0 && !empty($title_hi)) {
                $stmt = $pdo->prepare("INSERT INTO card_designs (category_id, title_hi, title_en, background_image, thumbnail, price, is_popular, is_new) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$category_id, $title_hi, $title_en, $bg_image, $thumb, $price, $is_popular, $is_new]);
                $new_card_id = $pdo->lastInsertId();

                $stmt_ed = $pdo->prepare("INSERT INTO card_editor_settings (card_design_id) VALUES (?)");
                $stmt_ed->execute([$new_card_id]);

                $success = 'Card design added successfully with uploaded background.';
            } else {
                $error = 'Category and Title are required.';
            }
        } elseif ($action === 'delete') {
            $id = intval($_POST['id'] ?? 0);
            $stmt = $pdo->prepare("DELETE FROM card_designs WHERE id = ?");
            $stmt->execute([$id]);
            $success = 'Card design deleted successfully.';
        }
    }

    $categories = $pdo->query("SELECT * FROM categories WHERE status = 1")->fetchAll();
    $cards = $pdo->query("SELECT c.*, cat.name_en as cat_name FROM card_designs c LEFT JOIN categories cat ON c.category_id = cat.id ORDER BY c.id DESC")->fetchAll();
} catch (Exception $e) {
    $error = 'Database Error: ' . $e->getMessage();
    $categories = [];
    $cards = [];
}
?>

<?php if (!empty($success)): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 text-green-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 text-red-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="bg-white p-6 rounded-3xl shadow-sm border h-fit">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900">Upload New Card Design</h3>
        </div>
        <form method="POST" enctype="multipart/form-data" class="space-y-4 text-sm">
            <input type="hidden" name="action" value="add">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Select Category</label>
                <select name="category_id" required class="w-full px-3 py-2 border rounded-xl">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name_en'] ?? 'Category'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Card Title (Hindi)</label>
                <input type="text" name="title_hi" required placeholder="जैसे: भाजपा समर्थक कार्ड" class="w-full px-3 py-2 border rounded-xl">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Card Title (English)</label>
                <input type="text" name="title_en" required placeholder="BJP Supporter Card" class="w-full px-3 py-2 border rounded-xl">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Card Background Image (JPG, PNG, WEBP)</label>
                <input type="file" name="background_image" required accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                <span class="text-xs text-gray-400 mt-1 block">Recommended aspect ratio 4:5 or 1:1 HD resolution.</span>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Price (₹)</label>
                <input type="number" step="0.01" name="price" value="99.00" required class="w-full px-3 py-2 border rounded-xl">
            </div>
            <div class="flex items-center gap-4 pt-2">
                <label class="flex items-center gap-2 text-xs font-bold text-gray-700">
                    <input type="checkbox" name="is_popular" value="1" class="rounded text-indigo-600"> Popular
                </label>
                <label class="flex items-center gap-2 text-xs font-bold text-gray-700">
                    <input type="checkbox" name="is_new" value="1" class="rounded text-indigo-600"> New
                </label>
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow">Upload & Create Design</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Existing Card Designs Gallery</h3>
        <?php if (empty($cards)): ?>
            <p class="text-sm text-gray-500 text-center py-8">No card designs found. Upload your first card design using the form.</p>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <?php foreach ($cards as $card): ?>
                    <div class="bg-slate-50 border rounded-2xl p-4 flex gap-4 items-center">
                        <img src="<?php echo htmlspecialchars(get_image_url($card['background_image'], true)); ?>" class="w-20 h-24 object-cover rounded-xl shadow-md shrink-0 bg-gray-200">
                        <div class="flex-grow min-w-0">
                            <span class="text-xs font-bold text-indigo-600 uppercase"><?php echo htmlspecialchars($card['cat_name'] ?? 'General'); ?></span>
                            <h4 class="font-bold text-gray-900 truncate"><?php echo htmlspecialchars($card['title_en']); ?></h4>
                            <span class="text-xs font-bold text-gray-700 block mt-1">₹<?php echo number_format($card['price'], 2); ?></span>
                            <div class="mt-3 flex items-center gap-2">
                                <a href="card-editor.php?id=<?php echo $card['id']; ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow">
                                    <i class="fa-solid fa-pen-to-square mr-1"></i> Edit Layout
                                </a>
                                <form method="POST" onsubmit="return confirm('Delete this card design?');" class="inline">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $card['id']; ?>">
                                    <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 text-xs font-bold px-3 py-1.5 rounded-lg">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
