<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/language.php';
require_once __DIR__ . '/includes/functions.php';

$token = sanitize($_GET['token'] ?? '');
if (empty($token)) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT o.*, c.title_hi, c.title_en FROM orders o JOIN card_designs c ON o.card_design_id = c.id WHERE o.download_token = ? AND o.payment_status = 'success'");
$stmt->execute([$token]);
$order = $stmt->fetch();

if (!$order) {
    echo '<div class="max-w-7xl mx-auto px-4 py-20 text-center"><h2 class="text-2xl font-bold text-red-600 mb-4">Invalid or Expired Download Link</h2><a href="index.php" class="bg-indigo-600 text-white px-6 py-2 rounded-xl">Go Home</a></div>';
    exit;
}

$whatsapp_number = get_setting('whatsapp_number', '+919876543210');

require_once __DIR__ . '/includes/header.php';
?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-3xl shadow-2xl border overflow-hidden p-8 text-center">
        <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl shadow-inner">
            <i class="fa-solid fa-check"></i>
        </div>

        <span class="bg-green-50 text-green-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Payment Verified Successfully</span>
        <h1 class="text-3xl font-black text-gray-900 mt-3">Your Card is Ready!</h1>
        <p class="text-gray-600 text-sm mt-1 mb-8">Thank you <?php echo htmlspecialchars($order['customer_name']); ?>. Your personalized card has been generated in high definition.</p>

        <div class="bg-slate-100 rounded-2xl p-4 inline-block mb-8 shadow-inner border max-w-sm">
            <img src="<?php echo htmlspecialchars($order['generated_card_path'] ?? $order['photo_path']); ?>" alt="Generated Card" class="rounded-xl w-full max-h-96 object-contain shadow-md">
        </div>

        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="<?php echo htmlspecialchars($order['generated_card_path'] ?? $order['photo_path']); ?>" download="Political_Card_<?php echo $order['order_uuid']; ?>.png" class="bg-gradient-to-r from-orange-600 via-indigo-600 to-green-600 text-white font-bold py-4 px-8 rounded-2xl shadow-xl hover:opacity-95 transition flex items-center justify-center gap-3 text-lg">
                <i class="fa-solid fa-download"></i>
                <span><?php echo __('download_card'); ?></span>
            </a>
            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $whatsapp_number); ?>?text=Hello%20Support,%20my%20order%20ID%20is%20<?php echo $order['order_uuid']; ?>" target="_blank" class="bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-6 rounded-2xl shadow-lg transition flex items-center justify-center gap-3">
                <i class="fa-brands fa-whatsapp text-xl"></i>
                <span>WhatsApp Support</span>
            </a>
        </div>

        <div class="mt-8 pt-6 border-t text-xs text-gray-500">
            Order ID: <span class="font-mono font-bold text-gray-700"><?php echo htmlspecialchars($order['order_uuid']); ?></span> | Mobile: <span class="font-bold text-gray-700"><?php echo htmlspecialchars($order['mobile']); ?></span>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
