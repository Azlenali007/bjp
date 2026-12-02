<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once __DIR__ . '/../includes/admin-header.php';

$card_id = intval($_GET['id'] ?? 0);
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $elements_json = $_POST['elements_json'] ?? '[]';
    
    try {
        $stmt_chk = $pdo->prepare("SELECT id FROM card_editor_settings WHERE card_design_id = ?");
        $stmt_chk->execute([$card_id]);
        if ($stmt_chk->fetch()) {
            $stmt = $pdo->prepare("UPDATE card_editor_settings SET elements_json = ? WHERE card_design_id = ?");
            $stmt->execute([$elements_json, $card_id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO card_editor_settings (card_design_id, elements_json) VALUES (?, ?)");
            $stmt->execute([$card_id, $elements_json]);
        }
        $success = 'Card layout and elements saved successfully.';
    } catch (Exception $e) {
        error_log("Card Editor Save Error: " . $e->getMessage());
        $error = 'Failed to save settings: ' . $e->getMessage();
    }
}

// Bulletproof query with automatic schema check for elements_json column
$card = false;
try {
    $stmt = $pdo->prepare("SELECT c.*, e.elements_json FROM card_designs c LEFT JOIN card_editor_settings e ON c.id = e.card_design_id WHERE c.id = ?");
    $stmt->execute([$card_id]);
    $card = $stmt->fetch();
} catch (Exception $e) {
    try {
        @$pdo->exec("ALTER TABLE card_editor_settings ADD COLUMN elements_json TEXT;");
        $stmt = $pdo->prepare("SELECT c.*, e.elements_json FROM card_designs c LEFT JOIN card_editor_settings e ON c.id = e.card_design_id WHERE c.id = ?");
        $stmt->execute([$card_id]);
        $card = $stmt->fetch();
    } catch (Exception $ex) {
        error_log("Card Editor Fatal SQL Error: " . $ex->getMessage());
        $error = 'Database query failed: ' . $ex->getMessage();
    }
}

if (!$card) {
    echo '<div class="p-8 text-center max-w-xl mx-auto bg-white rounded-3xl shadow my-12"><h2 class="text-2xl font-bold text-red-600 mb-4">Card Design Not Found</h2><p class="text-gray-600 mb-6">The requested card design ID (' . $card_id . ') does not exist or could not be loaded.</p><a href="card-designs.php" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold">Back to Card Designs</a></div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$bg_image_url = get_image_url($card['background_image'], true);

$default_elements = [
    ["id" => "photo_1", "type" => "photo", "x" => 35, "y" => 22, "width" => 30, "height" => 35, "shape" => "circle"],
    ["id" => "text_1", "type" => "text", "text_type" => "username", "default_text" => "Aaris Ahmed", "x" => 50, "y" => 72, "font_size" => 36, "font_color" => "#FFFFFF"],
    ["id" => "text_2", "type" => "text", "text_type" => "additional", "default_text" => "समर्थक", "x" => 50, "y" => 67, "font_size" => 24, "font_color" => "#FFD700"]
];

$initial_elements_arr = !empty($card['elements_json']) ? json_decode($card['elements_json'], true) : $default_elements;
if (!is_array($initial_elements_arr)) {
    $initial_elements_arr = $default_elements;
}
?>

<script>
    const cardInitialElements = <?php echo json_encode($initial_elements_arr, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    
    function cardEditorApp() {
        return {
            elements: cardInitialElements,
            selectedId: null,
            samplePhoto: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400',
            init() {
                if (this.elements && this.elements.length > 0) {
                    this.selectedId = this.elements[0].id;
                }
            },
            getSelected() {
                return this.elements.find(el => el.id === this.selectedId) || null;
            },
            addPhotoElement() {
                let newEl = {
                    id: 'photo_' + Date.now(),
                    type: 'photo',
                    x: 40,
                    y: 30,
                    width: 25,
                    height: 30,
                    shape: 'circle'
                };
                this.elements.push(newEl);
                this.selectedId = newEl.id;
            },
            addTextElement() {
                let newEl = {
                    id: 'text_' + Date.now(),
                    type: 'text',
                    text_type: 'additional',
                    default_text: 'New Text',
                    x: 50,
                    y: 50,
                    font_size: 28,
                    font_color: '#FFFFFF'
                };
                this.elements.push(newEl);
                this.selectedId = newEl.id;
            },
            duplicateElement(el) {
                let clone = JSON.parse(JSON.stringify(el));
                clone.id = el.type + '_' + Date.now();
                clone.x += 3;
                clone.y += 3;
                this.elements.push(clone);
                this.selectedId = clone.id;
            },
            deleteElement(id) {
                this.elements = this.elements.filter(el => el.id !== id);
                if (this.elements.length > 0) {
                    this.selectedId = this.elements[0].id;
                } else {
                    this.selectedId = null;
                }
            }
        };
    }
</script>

<?php if (!empty($success)): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 text-green-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 text-red-700 rounded-r-lg text-sm"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-black text-gray-900">Multi-Element Visual Editor: <?php echo htmlspecialchars($card['title_en'] ?? 'Card'); ?></h2>
        <p class="text-xs text-gray-500 mt-1">Add, drag, resize, and style multiple photo and text elements over your background card image.</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="card-designs.php" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold px-4 py-2 rounded-xl text-sm transition">
            &larr; Back to Designs
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8" x-data="cardEditorApp()">
    <!-- Left Panel: Elements List & Selected Element Settings -->
    <div class="lg:col-span-5 bg-white p-6 rounded-3xl shadow-sm border flex flex-col justify-between space-y-6">
        <div class="space-y-4">
            <!-- Add Elements Bar -->
            <div class="flex gap-2">
                <button type="button" @click="addPhotoElement" class="flex-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold py-2.5 px-3 rounded-xl text-xs flex items-center justify-center gap-2 transition">
                    <i class="fa-solid fa-image"></i> + Add Photo
                </button>
                <button type="button" @click="addTextElement" class="flex-1 bg-orange-50 hover:bg-orange-100 text-orange-700 font-bold py-2.5 px-3 rounded-xl text-xs flex items-center justify-center gap-2 transition">
                    <i class="fa-solid fa-font"></i> + Add Text
                </button>
            </div>

            <!-- Elements List -->
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Card Elements Layer List</label>
                <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                    <template x-for="el in elements" :key="el.id">
                        <div @click="selectedId = el.id" :class="selectedId === el.id ? 'border-indigo-600 bg-indigo-50/50' : 'border-gray-200 hover:bg-gray-50'" class="flex items-center justify-between p-3 rounded-xl border cursor-pointer transition">
                            <div class="flex items-center gap-3">
                                <i :class="el.type === 'photo' ? 'fa-solid fa-image text-indigo-600' : 'fa-solid fa-font text-orange-600'"></i>
                                <div>
                                    <span class="text-xs font-bold text-gray-900 block" x-text="el.type === 'photo' ? 'Photo Element (' + el.shape + ')' : (el.text_type === 'username' ? 'User Name Field' : el.default_text)"></span>
                                    <span class="text-[10px] text-gray-400 font-mono" x-text="`X: ${Math.round(el.x)}% Y: ${Math.round(el.y)}%`"></span>
                                </div>
                            </div>
                            <div class="flex items-center gap-1">
                                <button type="button" @click.stop="duplicateElement(el)" class="p-1.5 text-gray-400 hover:text-indigo-600" title="Duplicate"><i class="fa-solid fa-copy text-xs"></i></button>
                                <button type="button" @click.stop="deleteElement(el.id)" class="p-1.5 text-gray-400 hover:text-red-600" title="Delete"><i class="fa-solid fa-trash text-xs"></i></button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Selected Element Settings Form -->
            <template x-if="getSelected()">
                <div class="bg-slate-50 p-4 rounded-2xl border space-y-4">
                    <div class="flex items-center justify-between border-b pb-2">
                        <span class="text-xs font-bold text-indigo-900 uppercase" x-text="'Editing: ' + (getSelected().type === 'photo' ? 'Photo Element' : 'Text Element')"></span>
                    </div>

                    <!-- Photo Settings -->
                    <template x-if="getSelected().type === 'photo'">
                        <div class="space-y-3 text-xs">
                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Photo Shape</label>
                                <select x-model="getSelected().shape" class="w-full px-3 py-2 border rounded-xl bg-white">
                                    <option value="circle">Circle (गोल)</option>
                                    <option value="square">Square (वर्ग)</option>
                                    <option value="rounded">Rounded Rectangle (गोलाकार)</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block font-bold text-gray-700 mb-1">Width (%)</label>
                                    <input type="number" x-model.number="getSelected().width" class="w-full px-3 py-2 border rounded-xl bg-white">
                                </div>
                                <div>
                                    <label class="block font-bold text-gray-700 mb-1">Height (%)</label>
                                    <input type="number" x-model.number="getSelected().height" class="w-full px-3 py-2 border rounded-xl bg-white">
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Text Settings -->
                    <template x-if="getSelected().type === 'text'">
                        <div class="space-y-3 text-xs">
                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Text Type</label>
                                <select x-model="getSelected().text_type" class="w-full px-3 py-2 border rounded-xl bg-white">
                                    <option value="username">User Name (Dynamic)</option>
                                    <option value="additional">Additional Text (Static)</option>
                                </select>
                            </div>
                            <template x-if="getSelected().text_type === 'additional'">
                                <div>
                                    <label class="block font-bold text-gray-700 mb-1">Default Text</label>
                                    <input type="text" x-model="getSelected().default_text" class="w-full px-3 py-2 border rounded-xl bg-white">
                                </div>
                            </template>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block font-bold text-gray-700 mb-1">Font Size</label>
                                    <input type="number" x-model.number="getSelected().font_size" class="w-full px-3 py-2 border rounded-xl bg-white">
                                </div>
                                <div>
                                    <label class="block font-bold text-gray-700 mb-1">Text Color</label>
                                    <input type="color" x-model="getSelected().font_color" class="w-full h-9 p-1 border rounded-xl bg-white cursor-pointer">
                                </div>
                            </div>
                        </div>
                    </template>

                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Position X (%)</label>
                            <input type="number" x-model.number="getSelected().x" class="w-full px-3 py-2 border rounded-xl bg-white">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Position Y (%)</label>
                            <input type="number" x-model.number="getSelected().y" class="w-full px-3 py-2 border rounded-xl bg-white">
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Save Form -->
        <form method="POST">
            <input type="hidden" name="elements_json" :value="JSON.stringify(elements)">
            <button type="submit" class="w-full bg-gradient-to-r from-orange-600 via-indigo-600 to-green-600 text-white font-bold py-3.5 rounded-xl shadow-xl hover:opacity-95 transition">
                Save All Layout Settings
            </button>
        </form>
    </div>

    <!-- Right Panel: Live Interactive Preview -->
    <div class="lg:col-span-7 bg-white p-6 rounded-3xl shadow-sm border flex flex-col items-center justify-center relative">
        <div class="w-full flex justify-between items-center mb-4">
            <h3 class="font-bold text-gray-800 text-sm">Live Card Preview (Drag elements to position)</h3>
            <div class="flex items-center gap-2">
                <label class="text-xs font-semibold text-gray-500">Test Photo:</label>
                <input type="file" accept="image/*" @change="const r = new FileReader(); r.onload = (e) => samplePhoto = e.target.result; r.readAsDataURL($event.target.files[0]);" class="text-xs w-36">
            </div>
        </div>

        <div class="relative w-full max-w-md aspect-[4/5] bg-slate-900 rounded-2xl overflow-hidden shadow-2xl border flex items-center justify-center select-none">
            <!-- Background Image -->
            <img src="<?php echo htmlspecialchars($bg_image_url); ?>" class="absolute inset-0 w-full h-full object-contain pointer-events-none" onerror="this.onerror=null; this.src='../assets/images/cards/bjp_default.png';">

            <!-- Loop Elements -->
            <template x-for="el in elements" :key="el.id">
                <div @mousedown.stop="selectedId = el.id"
                    class="absolute cursor-move transition-shadow"
                    :class="selectedId === el.id ? 'ring-2 ring-indigo-500 ring-offset-2' : ''"
                    :style="el.type === 'photo' ? 
                        `left: ${el.x}%; top: ${el.y}%; width: ${el.width}%; height: ${el.height}%;` :
                        `left: ${el.x}%; top: ${el.y}%; transform: translate(-50%, -50%);`"
                    @mousedown.prevent="
                        selectedId = el.id;
                        let startX = $event.clientX, startY = $event.clientY;
                        let initialX = el.x, initialY = el.y;
                        let parentRect = $el.parentElement.getBoundingClientRect();
                        let onMouseMove = (e) => {
                            el.x = Math.max(0, Math.min(95, initialX + ((e.clientX - startX) / parentRect.width) * 100));
                            el.y = Math.max(0, Math.min(95, initialY + ((e.clientY - startY) / parentRect.height) * 100));
                        };
                        let onMouseUp = () => { window.removeEventListener('mousemove', onMouseMove); window.removeEventListener('mouseup', onMouseUp); };
                        window.addEventListener('mousemove', onMouseMove);
                        window.addEventListener('mouseup', onMouseUp);
                    ">
                    
                    <!-- Photo Element Render -->
                    <template x-if="el.type === 'photo'">
                        <div class="w-full h-full relative group overflow-hidden bg-indigo-500/20 flex items-center justify-center"
                            :style="el.shape === 'circle' ? 'border-radius: 50%;' : (el.shape === 'rounded' ? 'border-radius: 12px;' : 'border-radius: 0;')">
                            <img :src="samplePhoto" class="w-full h-full object-cover pointer-events-none" :style="el.shape === 'circle' ? 'border-radius: 50%;' : (el.shape === 'rounded' ? 'border-radius: 12px;' : 'border-radius: 0;')">
                        </div>
                    </template>

                    <!-- Text Element Render -->
                    <template x-if="el.type === 'text'">
                        <div class="font-black text-center whitespace-nowrap px-2 py-0.5 rounded cursor-move"
                            :style="`font-size: ${el.font_size * 0.75}px; color: ${el.font_color}; text-shadow: 0 2px 4px rgba(0,0,0,0.8);`"
                            x-text="el.text_type === 'username' ? 'Aaris Ahmed (Name)' : el.default_text">
                        </div>
                    </template>
                </div>
            </template>
        </div>
        <p class="text-xs text-gray-400 mt-3 text-center">Click any element in the list or on the card to configure and drag.</p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
