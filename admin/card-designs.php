<?php
require_once __DIR__ . '/../includes/admin-header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $category_id = intval($_POST['category_id'] ?? 0);
        $title_hi = trim($_POST['title_hi'] ?? '');
        $title_en = trim($_POST['title_en'] ?? '');
        $price = floatval($_POST['price'] ?? 99.00);
        $is_popular = isset($_POST['is_popular']) ? 1 : 0;
        $is_new = isset($_POST['is_new']) ? 1 : 0;

        // Use default asset image or uploaded image
        $bg_image = 'assets/images/cards/bjp_default.png';
        $thumb = 'assets/images/cards/bjp_default_thumb.png';

        if ($category_id > 0 && !empty($title_hi)) {
            $stmt = $pdo->prepare("INSERT INTO card_designs (category_id, title_hi, title_en, background_image, thumbnail, price, is_popular, is_new) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$category_id, $title_hi, $title_en, $bg_image, $thumb, $price, $is_popular, $is_new]);
            $new_card_id = $pdo->lastInsertId();

            // Create default editor settings for this card
            $stmt_ed = $pdo->prepare("INSERT INTO card_editor_settings (card_design_id) VALUES (?)");
            $stmt_ed->execute([$new_card_id]);

            $success = 'Card design added successfully.';
        } else {
            $error = 'Category and Hindi title are required.';
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM card_designs WHERE id = ?");
        $stmt->execute([$id]);
        $success = 'Card design deleted successfully.';
    }
}

$categories = $pdo->query("SELECT * FROM categories WHERE status = 1")->fetchAll();
$cards = $pdo->query("SELECT c.*, cat.name_en as cat_name FROM card_designs c JOIN categories cat ON c.category_id = cat.id ORDER BY c.id DESC")->fetchAll();
?>

<?php if (!empty($success)): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 text-green-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 text-red-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="bg-white p-6 rounded-3xl shadow-sm border h-fit">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Add Card Design</h3>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="add">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Category</label>
                <select name="category_id" required class="w-full px-3 py-2 border rounded-xl text-sm">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name_en']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Title (Hindi)</label>
                <input type="text" name="title_hi" required class="w-full px-3 py-2 border rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Title (English)</label>
                <input type="text" name="title_en" required class="w-full px-3 py-2 border rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Price (₹)</label>
                <input type="number" step="0.01" name="price" value="99.00" required class="w-full px-3 py-2 border rounded-xl text-sm">
            </div>
            <div class="flex items-center gap-4 pt-2">
                <label class="flex items-center gap-2 text-xs font-bold text-gray-700">
                    <input type="checkbox" name="is_popular" value="1" class="rounded text-indigo-600"> Popular
                </label>
                <label class="flex items-center gap-2 text-xs font-bold text-gray-700">
                    <input type="checkbox" name="is_new" value="1" class="rounded text-indigo-600"> New
                </label>
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-xl text-sm shadow">Add Design</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-900">All Card Designs</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 uppercase text-xs text-gray-700">
                    <tr>
                        <th class="p-4">Design</th>
                        <th class="p-4">Title</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Price</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($cards as $card): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4">
                                <img src="../<?php echo htmlspecialchars($card['thumbnail']); ?>" class="w-12 h-14 object-cover rounded-lg shadow-sm">
                            </td>
                            <td class="p-4 font-semibold text-gray-900">
                                <?php echo htmlspecialchars($card['title_en']); ?>
                                <span class="block text-xs text-gray-500"><?php echo htmlspecialchars($card['title_hi']); ?></span>
                            </td>
                            <td class="p-4"><span class="bg-indigo-50 text-indigo-700 px-2.5 py-1 rounded-full text-xs font-bold"><?php echo htmlspecialchars($card['cat_name']); ?></span></td>
                            <td class="p-4 font-bold text-gray-900">₹<?php echo number_format($card['price'], 2); ?></td>
                            <td class="p-4 text-right space-x-2">
                                <a href="card-editor.php?id=<?php echo $card['id']; ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs px-3 py-1.5 rounded-lg shadow">Editor</a>
                                <form method="POST" onsubmit="return confirm('Delete design?');" class="inline">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $card['id']; ?>">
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
