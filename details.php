<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/language.php';
require_once __DIR__ . '/includes/functions.php';

$card_id = intval($_GET['card_id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM card_designs WHERE id = ? AND status = 1");
$stmt->execute([$card_id]);
$card = $stmt->fetch();

if (!$card) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $consent = isset($_POST['consent']);

    if (empty($full_name) || empty($mobile) || !isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please fill in all required fields and upload your photograph.';
    } elseif (!preg_match('/^[6-9]\d{9}$/', $mobile) && strlen($mobile) < 10) {
        $error = 'Please enter a valid mobile number.';
    } elseif (!$consent) {
        $error = 'Please accept the privacy consent to continue.';
    } else {
        $file = $_FILES['photo'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $allowed)) {
            $error = 'Invalid photo format. Allowed: JPG, PNG, WEBP.';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $error = 'File size too large. Maximum allowed size is 5MB.';
        } else {
            $new_filename = 'photo_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
            $upload_dir = __DIR__ . '/storage/uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $dest = $upload_dir . $new_filename;

            if (move_uploaded_file($file['tmp_name'], $dest)) {
                $photo_path = 'storage/uploads/' . $new_filename;
                $order_uuid = generate_uuid();
                $price = $card['price'];

                // Insert or update customer
                $stmt_cust = $pdo->prepare("INSERT INTO customers (name, mobile) VALUES (?, ?) ON DUPLICATE KEY UPDATE name = VALUES(name), total_orders = total_orders + 1");
                $stmt_cust->execute([$full_name, $mobile]);

                // Insert order
                $stmt_ord = $pdo->prepare("INSERT INTO orders (order_uuid, customer_name, mobile, card_design_id, photo_path, amount, payment_status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
                $stmt_ord->execute([$order_uuid, $full_name, $mobile, $card_id, $photo_path, $price]);
                $order_id = $pdo->lastInsertId();

                // Store order id in session for payment page
                $_SESSION['pending_order_id'] = $order_id;
                header('Location: payment.php');
                exit;
            } else {
                $error = 'Failed to upload photograph. Please try again.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-3xl shadow-xl border overflow-hidden p-8">
        <div class="text-center mb-8">
            <span class="bg-indigo-50 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Step 2 of 3</span>
            <h1 class="text-3xl font-black text-gray-900 mt-2">Enter Your Details</h1>
            <p class="text-gray-600 text-sm mt-1">Provide your name, mobile number, and photograph to personalize your card.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 text-red-700 rounded-r-lg text-sm">
                <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{ photoName: '', photoPreview: null }">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo __('name_label'); ?></label>
                <input type="text" name="full_name" required placeholder="जैसे: अमित कुमार" class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo __('mobile_label'); ?></label>
                <input type="tel" name="mobile" required placeholder="9876543210" pattern="[0-9]{10}" class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none">
                <span class="text-xs text-gray-500 mt-1 block">For order updates and downloading your card.</span>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo __('photo_label'); ?></label>
                <div class="border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center hover:border-indigo-500 transition cursor-pointer relative bg-slate-50">
                    <input type="file" name="photo" id="photoInput" required accept="image/jpeg,image/png,image/webp" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                        @change="photoName = $event.target.files[0].name; const reader = new FileReader(); reader.onload = (e) => photoPreview = e.target.result; reader.readAsDataURL($event.target.files[0]);">
                    
                    <template x-if="!photoPreview">
                        <div class="space-y-2">
                            <div class="w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto text-xl">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </div>
                            <span class="block text-sm font-semibold text-gray-700">Click to upload or drag & drop</span>
                            <span class="block text-xs text-gray-500">JPG, PNG, WEBP (Max 5MB)</span>
                        </div>
                    </template>

                    <template x-if="photoPreview">
                        <div class="space-y-3">
                            <img :src="photoPreview" class="w-28 h-28 object-cover rounded-full mx-auto shadow-md border-4 border-white">
                            <span class="block text-xs font-bold text-indigo-600" x-text="photoName"></span>
                            <span class="block text-xs text-gray-500">Click to replace photo</span>
                        </div>
                    </template>
                </div>
            </div>

            <div class="flex items-start gap-3 pt-2">
                <input type="checkbox" name="consent" id="consent" required class="mt-1 w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                <label for="consent" class="text-xs text-gray-600 leading-relaxed">
                    I consent to the collection and processing of my photograph and mobile number solely for generating my personalized custom card in accordance with the <a href="privacy-policy.php" target="_blank" class="text-indigo-600 underline font-semibold">Privacy Policy</a>.
                </label>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-gradient-to-r from-orange-600 via-indigo-600 to-green-600 text-white font-bold py-4 px-6 rounded-2xl shadow-xl hover:opacity-95 transition flex items-center justify-center gap-3 text-lg">
                    <span><?php echo __('submit_details'); ?></span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
