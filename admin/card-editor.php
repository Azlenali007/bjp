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
    $success = 'Card editor settings updated and saved successfully.';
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

<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-black text-gray-900">Visual Layout Editor: <?php echo htmlspecialchars($card['title_en']); ?></h2>
        <p class="text-xs text-gray-500 mt-1">Adjust photo and text positions interactively over the actual card background image.</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="card-designs.php" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold px-4 py-2 rounded-xl text-sm transition">
            &larr; Back to Designs
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8" x-data="{
    activeTab: 'photo',
    photoX: <?php echo $card['photo_x']; ?>,
    photoY: <?php echo $card['photo_y']; ?>,
    photoW: <?php echo $card['photo_width']; ?>,
    photoH: <?php echo $card['photo_height']; ?>,
    photoShape: '<?php echo $card['photo_shape']; ?>',
    nameX: <?php echo $card['name_x']; ?>,
    nameY: <?php echo $card['name_y']; ?>,
    fontSize: <?php echo $card['font_size']; ?>,
    fontColor: '<?php echo $card['font_color']; ?>',
    sampleName: 'Aaris Ahmed',
    additionalText: '<?php echo htmlspecialchars($card['additional_text']); ?>',
    addTextX: <?php echo $card['add_text_x']; ?>,
    addTextY: <?php echo $card['add_text_y']; ?>,
    addTextSize: <?php echo $card['add_text_size']; ?>,
    addTextColor: '<?php echo $card['add_text_color']; ?>',
    samplePhoto: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400'
}">
    <!-- Left Controls Panel -->
    <div class="lg:col-span-5 bg-white p-6 rounded-3xl shadow-sm border flex flex-col justify-between">
        <div class="space-y-6">
            <!-- Tabs -->
            <div class="flex bg-gray-100 p-1.5 rounded-2xl gap-1 text-xs font-bold">
                <button type="button" @click="activeTab = 'photo'" :class="activeTab === 'photo' ? 'bg-indigo-600 text-white shadow' : 'text-gray-600 hover:bg-gray-200'" class="flex-1 py-2.5 rounded-xl transition">Photo Settings</button>
                <button type="button" @click="activeTab = 'text'" :class="activeTab === 'text' ? 'bg-indigo-600 text-white shadow' : 'text-gray-600 hover:bg-gray-200'" class="flex-1 py-2.5 rounded-xl transition">Name & Text</button>
                <button type="button" @click="activeTab = 'advanced'" :class="activeTab === 'advanced' ? 'bg-indigo-600 text-white shadow' : 'text-gray-600 hover:bg-gray-200'" class="flex-1 py-2.5 rounded-xl transition">Coordinates</button>
            </div>

            <form method="POST" id="editorForm" class="space-y-4">
                <input type="hidden" name="photo_x" x-model="photoX">
                <input type="hidden" name="photo_y" x-model="photoY">
                <input type="hidden" name="photo_width" x-model="photoW">
                <input type="hidden" name="photo_height" x-model="photoH">
                <input type="hidden" name="name_x" x-model="nameX">
                <input type="hidden" name="name_y" x-model="nameY">
                <input type="hidden" name="add_text_x" x-model="addTextX">
                <input type="hidden" name="add_text_y" x-model="addTextY">

                <!-- Tab 1: Photo Settings -->
                <div x-show="activeTab === 'photo'" class="space-y-4">
                    <h3 class="font-bold text-gray-900 text-sm">User Photograph Configuration</h3>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Photo Shape</label>
                        <select name="photo_shape" x-model="photoShape" class="w-full px-3 py-2 border rounded-xl text-sm">
                            <option value="circle">Circle (गोल)</option>
                            <option value="rectangle">Rectangle (आयताकार)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Upload Sample Photo for Testing</label>
                        <input type="file" accept="image/*" @change="const r = new FileReader(); r.onload = (e) => samplePhoto = e.target.result; r.readAsDataURL($event.target.files[0]);" class="w-full text-xs text-gray-500 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-indigo-50 file:text-indigo-700 font-bold">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Photo Width</label>
                            <input type="number" x-model.number="photoW" class="w-full px-3 py-2 border rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Photo Height</label>
                            <input type="number" x-model.number="photoH" class="w-full px-3 py-2 border rounded-xl text-sm">
                        </div>
                    </div>
                </div>

                <!-- Tab 2: Name & Text -->
                <div x-show="activeTab === 'text'" class="space-y-4">
                    <h3 class="font-bold text-gray-900 text-sm">Name & Additional Text</h3>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Sample Name for Testing</label>
                        <input type="text" x-model="sampleName" class="w-full px-3 py-2 border rounded-xl text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Font Size</label>
                            <input type="number" name="font_size" x-model.number="fontSize" class="w-full px-3 py-2 border rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Text Color</label>
                            <input type="color" name="font_color" x-model="fontColor" class="w-full h-10 p-1 border rounded-xl cursor-pointer">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Additional Text</label>
                        <input type="text" name="additional_text" x-model="additionalText" class="w-full px-3 py-2 border rounded-xl text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Add. Text Size</label>
                            <input type="number" name="add_text_size" x-model.number="addTextSize" class="w-full px-3 py-2 border rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Add. Text Color</label>
                            <input type="color" name="add_text_color" x-model="addTextColor" class="w-full h-10 p-1 border rounded-xl cursor-pointer">
                        </div>
                    </div>
                </div>

                <!-- Tab 3: Coordinates -->
                <div x-show="activeTab === 'advanced'" class="space-y-4">
                    <h3 class="font-bold text-gray-900 text-sm">Exact Coordinate Numbers</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Photo X</label>
                            <input type="number" x-model.number="photoX" class="w-full px-3 py-2 border rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Photo Y</label>
                            <input type="number" x-model.number="photoY" class="w-full px-3 py-2 border rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Name X</label>
                            <input type="number" x-model.number="nameX" class="w-full px-3 py-2 border rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Name Y</label>
                            <input type="number" x-model.number="nameY" class="w-full px-3 py-2 border rounded-xl text-sm">
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t">
                    <button type="submit" class="w-full bg-gradient-to-r from-orange-600 via-indigo-600 to-green-600 text-white font-bold py-3.5 rounded-xl shadow-xl hover:opacity-95 transition">
                        Save Card Layout Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Live Preview Panel -->
    <div class="lg:col-span-7 bg-white p-6 rounded-3xl shadow-sm border flex flex-col items-center justify-center relative">
        <div class="w-full flex justify-between items-center mb-4">
            <h3 class="font-bold text-gray-800 text-sm">Live Interactive Card Preview (Drag elements to reposition)</h3>
            <span class="text-xs bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full font-bold">HD 1000x1250 Canvas</span>
        </div>

        <div class="relative w-full max-w-md aspect-[4/5] bg-slate-900 rounded-2xl overflow-hidden shadow-2xl border flex items-center justify-center">
            <!-- Background Card Image -->
            <img src="../<?php echo htmlspecialchars($card['background_image']); ?>" class="absolute inset-0 w-full h-full object-contain pointer-events-none">

            <!-- Draggable Photo Box -->
            <div class="absolute cursor-move border-2 border-dashed border-indigo-400 bg-indigo-500/30 flex items-center justify-center shadow-lg group"
                :style="`left: ${(photoX / 1000) * 100}%; top: ${(photoY / 1250) * 100}%; width: ${(photoW / 1000) * 100}%; height: ${(photoH / 1250) * 100}%; border-radius: ${photoShape === 'circle' ? '50%' : '12px'};`"
                @mousedown.prevent="
                    let startX = $event.clientX, startY = $event.clientY;
                    let initialX = photoX, initialY = photoY;
                    let onMouseMove = (e) => {
                        photoX = Math.max(0, Math.min(800, initialX + (e.clientX - startX) * 2));
                        photoY = Math.max(0, Math.min(1000, initialY + (e.clientY - startY) * 2));
                    };
                    let onMouseUp = () => { window.removeEventListener('mousemove', onMouseMove); window.removeEventListener('mouseup', onMouseUp); };
                    window.addEventListener('mousemove', onMouseMove);
                    window.addEventListener('mouseup', onMouseUp);
                ">
                <img :src="samplePhoto" class="w-full h-full object-cover pointer-events-none" :style="`border-radius: ${photoShape === 'circle' ? '50%' : '12px'};`">
                <span class="absolute bg-indigo-600 text-white text-[10px] px-2 py-0.5 rounded shadow opacity-0 group-hover:opacity-100 transition">Drag Photo</span>
            </div>

            <!-- Draggable Name Text -->
            <div class="absolute cursor-move font-black text-center whitespace-nowrap px-3 py-1 rounded hover:bg-indigo-500/20 transition"
                :style="`left: ${(nameX / 1000) * 100}%; top: ${(nameY / 1250) * 100}%; font-size: ${fontSize * 0.75}px; color: ${fontColor}; transform: translate(-50%, -50%); text-shadow: 0 2px 4px rgba(0,0,0,0.8);`"
                @mousedown.prevent="
                    let startX = $event.clientX, startY = $event.clientY;
                    let initialX = nameX, initialY = nameY;
                    let onMouseMove = (e) => {
                        nameX = Math.max(50, Math.min(950, initialX + (e.clientX - startX) * 2));
                        nameY = Math.max(50, Math.min(1200, initialY + (e.clientY - startY) * 2));
                    };
                    let onMouseUp = () => { window.removeEventListener('mousemove', onMouseMove); window.removeEventListener('mouseup', onMouseUp); };
                    window.addEventListener('mousemove', onMouseMove);
                    window.addEventListener('mouseup', onMouseUp);
                " x-text="sampleName">
            </div>

            <!-- Draggable Additional Text -->
            <div class="absolute cursor-move font-bold text-center whitespace-nowrap px-2 py-0.5 rounded hover:bg-indigo-500/20 transition"
                :style="`left: ${(addTextX / 1000) * 100}%; top: ${(addTextY / 1250) * 100}%; font-size: ${addTextSize * 0.75}px; color: ${addTextColor}; transform: translate(-50%, -50%); text-shadow: 0 2px 4px rgba(0,0,0,0.8);`"
                @mousedown.prevent="
                    let startX = $event.clientX, startY = $event.clientY;
                    let initialX = addTextX, initialY = addTextY;
                    let onMouseMove = (e) => {
                        addTextX = Math.max(50, Math.min(950, initialX + (e.clientX - startX) * 2));
                        addTextY = Math.max(50, Math.min(1200, initialY + (e.clientY - startY) * 2));
                    };
                    let onMouseUp = () => { window.removeEventListener('mousemove', onMouseMove); window.removeEventListener('mouseup', onMouseUp); };
                    window.addEventListener('mousemove', onMouseMove);
                    window.addEventListener('mouseup', onMouseUp);
                " x-text="additionalText">
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-3 text-center">Click and drag photo or text directly on the card to reposition instantly.</p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
