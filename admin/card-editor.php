<?php
require_once __DIR__ . '/../includes/admin-header.php';

$card_id = intval($_GET['id'] ?? 0);
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $photo_x = intval($_POST['photo_x'] ?? 350);
    $photo_y = intval($_POST['photo_y'] ?? 280);
    $photo_width = intval($_POST['photo_width'] ?? 300);
    $photo_height = intval($_POST['photo_height'] ?? 350);
    $photo_shape = sanitize($_POST['photo_shape'] ?? 'circle');
    $name_x = intval($_POST['name_x'] ?? 500);
    $name_y = intval($_POST['name_y'] ?? 720);
    $font_size = intval($_POST['font_size'] ?? 36);
    $font_color = sanitize($_POST['font_color'] ?? '#FFFFFF');
    $additional_text = sanitize($_POST['additional_text'] ?? '');
    $add_text_x = intval($_POST['add_text_x'] ?? 500);
    $add_text_y = intval($_POST['add_text_y'] ?? 670);
    $add_text_size = intval($_POST['add_text_size'] ?? 24);
    $add_text_color = sanitize($_POST['add_text_color'] ?? '#FFD700');

    $stmt = $pdo->prepare("UPDATE card_editor_settings SET photo_x = ?, photo_y = ?, photo_width = ?, photo_height = ?, photo_shape = ?, name_x = ?, name_y = ?, font_size = ?, font_color = ?, additional_text = ?, add_text_x = ?, add_text_y = ?, add_text_size = ?, add_text_color = ? WHERE card_design_id = ?");
    $stmt->execute([$photo_x, $photo_y, $photo_width, $photo_height, $photo_shape, $name_x, $name_y, $font_size, $font_color, $additional_text, $add_text_x, $add_text_y, $add_text_size, $add_text_color, $card_id]);
    $success = 'Card editor settings updated successfully.';
}

$stmt = $pdo->prepare("SELECT c.*, e.* FROM card_designs c JOIN card_editor_settings e ON c.id = e.card_design_id WHERE c.id = ?");
$stmt->execute([$card_id]);
$card = $stmt->fetch();

if (!$card) {
    echo '<div class="p-8 text-center"><h2 class="text-xl font-bold text-red-600">Card design not found.</h2><a href="card-designs.php" class="text-indigo-600 underline mt-4 block">Back to designs</a></div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}
?>

<?php if (!empty($success)): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 text-green-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-black text-gray-900">Visual Card Editor: <?php echo htmlspecialchars($card['title_en']); ?></h2>
        <p class="text-xs text-gray-500 mt-1">Configure photo and text coordinates for automated PHP GD card generation.</p>
    </div>
    <a href="card-designs.php" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold px-4 py-2 rounded-xl text-sm">
        &larr; Back to Designs
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8" x-data="{
    photoX: <?php echo $card['photo_x']; ?>,
    photoY: <?php echo $card['photo_y']; ?>,
    photoW: <?php echo $card['photo_width']; ?>,
    photoH: <?php echo $card['photo_height']; ?>,
    nameX: <?php echo $card['name_x']; ?>,
    nameY: <?php echo $card['name_y']; ?>,
    fontSize: <?php echo $card['font_size']; ?>,
    fontColor: '<?php echo $card['font_color']; ?>'
}">
    <div class="bg-white p-6 rounded-3xl shadow-sm border space-y-4">
        <h3 class="text-lg font-bold text-gray-950 border-b pb-2">Coordinates & Settings</h3>
        <form method="POST" class="space-y-4 text-sm">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Photo X</label>
                    <input type="number" name="photo_x" x-model.number="photoX" class="w-full px-3 py-2 border rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Photo Y</label>
                    <input type="number" name="photo_y" x-model.number="photoY" class="w-full px-3 py-2 border rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Photo Width</label>
                    <input type="number" name="photo_width" x-model.number="photoW" class="w-full px-3 py-2 border rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Photo Height</label>
                    <input type="number" name="photo_height" x-model.number="photoH" class="w-full px-3 py-2 border rounded-xl">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Photo Shape</label>
                <select name="photo_shape" class="w-full px-3 py-2 border rounded-xl">
                    <option value="circle" <?php echo $card['photo_shape'] === 'circle' ? 'selected' : ''; ?>>Circle</option>
                    <option value="rectangle" <?php echo $card['photo_shape'] === 'rectangle' ? 'selected' : ''; ?>>Rectangle</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Name X</label>
                    <input type="number" name="name_x" x-model.number="nameX" class="w-full px-3 py-2 border rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Name Y</label>
                    <input type="number" name="name_y" x-model.number="nameY" class="w-full px-3 py-2 border rounded-xl">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Font Size</label>
                    <input type="number" name="font_size" x-model.number="fontSize" class="w-full px-3 py-2 border rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Text Color</label>
                    <input type="color" name="font_color" x-model="fontColor" class="w-full h-10 p-1 border rounded-xl cursor-pointer">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Additional Text</label>
                <input type="text" name="additional_text" value="<?php echo htmlspecialchars($card['additional_text']); ?>" class="w-full px-3 py-2 border rounded-xl">
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow">Save Editor Settings</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white p-6 rounded-3xl shadow-sm border flex flex-col items-center justify-center relative">
        <h3 class="text-sm font-bold text-gray-500 mb-4 self-start">Live Interactive Preview</h3>
        <div class="relative max-w-md w-full bg-slate-200 rounded-2xl overflow-hidden shadow-2xl border aspect-[4/5]">
            <img src="../<?php echo htmlspecialchars($card['background_image']); ?>" class="w-full h-full object-contain">
            
            <!-- Simulated User Photo Box -->
            <div class="absolute border-2 border-dashed border-indigo-600 bg-indigo-500/20 flex items-center justify-center text-xs font-bold text-indigo-900 rounded-full"
                :style="`left: ${photoX / 10}% ; top: ${photoY / 10}%; width: ${photoW / 5}px; height: ${photoH / 5}px;`">
                Photo
            </div>

            <!-- Simulated Name Box -->
            <div class="absolute font-black text-center w-full"
                :style="`left: 0; top: ${nameY / 10}%; font-size: 16px; color: ${fontColor};`">
                Aaris Ahmed
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
