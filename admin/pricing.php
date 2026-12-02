<?php
require_once __DIR__ . '/../includes/admin-header.php';

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $card_id = intval($_POST['card_id'] ?? 0);
    $price = floatval($_POST['price'] ?? 99.00);
    $stmt = $pdo->prepare("UPDATE card_designs SET price = ? WHERE id = ?");
    $stmt->execute([$price, $card_id]);
    $success = 'Card price updated successfully.';
}

$cards = $pdo->query("SELECT c.*, cat.name_en as cat_name FROM card_designs c JOIN categories cat ON c.category_id = cat.id ORDER BY c.id DESC")->fetchAll();
?>

<?php if (!empty($success)): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 text-green-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<div class="bg-white rounded-3xl shadow-sm border overflow-hidden">
    <div class="p-6 border-b">
        <h3 class="text-lg font-bold text-gray-900">Card Design Pricing Management</h3>
        <p class="text-xs text-gray-500 mt-1">Set individual prices for each card design. Prices remain hidden on the homepage and gallery, appearing only on the checkout payment page.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50 uppercase text-xs text-gray-700">
                <tr>
                    <th class="p-4">Design</th>
                    <th class="p-4">Title</th>
                    <th class="p-4">Category</th>
                    <th class="p-4">Current Price (₹)</th>
                    <th class="p-4 text-right">Update Price</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($cards as $card): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="p-4"><img src="../<?php echo htmlspecialchars($card['thumbnail']); ?>" class="w-12 h-14 object-cover rounded-lg shadow-sm"></td>
                        <td class="p-4 font-semibold text-gray-900"><?php echo htmlspecialchars($card['title_en']); ?></td>
                        <td class="p-4"><span class="bg-indigo-50 text-indigo-700 px-2.5 py-1 rounded-full text-xs font-bold"><?php echo htmlspecialchars($card['cat_name']); ?></span></td>
                        <form method="POST">
                            <input type="hidden" name="card_id" value="<?php echo $card['id']; ?>">
                            <td class="p-4">
                                <input type="number" step="0.01" name="price" value="<?php echo $card['price']; ?>" class="w-28 px-3 py-2 border rounded-xl font-bold text-gray-900">
                            </td>
                            <td class="p-4 text-right">
                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs px-4 py-2 rounded-xl shadow">Save</button>
                            </td>
                        </form>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
