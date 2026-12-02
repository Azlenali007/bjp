<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/language.php';
require_once __DIR__ . '/includes/functions.php';

$search_result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $search_query = trim($_POST['search_query'] ?? '');
    if (empty($search_query)) {
        $error = 'Please enter your Order ID or Mobile Number.';
    } else {
        $stmt = $pdo->prepare("SELECT o.*, c.title_hi, c.title_en FROM orders o JOIN card_designs c ON o.card_design_id = c.id WHERE o.order_uuid = ? OR o.mobile = ? ORDER BY o.created_at DESC LIMIT 1");
        $stmt->execute([$search_query, $search_query]);
        $search_result = $stmt->fetch();

        if (!$search_result) {
            $error = 'No order found matching your search.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-3xl shadow-xl border p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-black text-gray-900"><?php echo __('track_order'); ?></h1>
            <p class="text-gray-600 text-sm mt-1">Enter your Order ID or registered Mobile Number to retrieve your card.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 text-red-700 rounded-r-lg text-sm">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4 mb-8">
            <div>
                <input type="text" name="search_query" required placeholder="Enter Order ID (e.g. uuid) or Mobile Number" class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg transition">
                Search Order
            </button>
        </form>

        <?php if ($search_result): ?>
            <div class="bg-slate-50 p-6 rounded-2xl border space-y-4">
                <div class="flex justify-between items-center border-b pb-3">
                    <div>
                        <span class="text-xs font-bold text-gray-500 block">ORDER ID</span>
                        <span class="font-mono font-bold text-gray-900 text-sm"><?php echo htmlspecialchars($search_result['order_uuid']); ?></span>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-gray-500 block">STATUS</span>
                        <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo $search_result['payment_status'] === 'success' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700'; ?>">
                            <?php echo ucfirst($search_result['payment_status']); ?>
                        </span>
                    </div>
                </div>

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Customer Name:</span>
                        <span class="font-bold text-gray-900"><?php echo htmlspecialchars($search_result['customer_name']); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Card Design:</span>
                        <span class="font-bold text-gray-900"><?php echo htmlspecialchars($current_lang === 'hi' ? $search_result['title_hi'] : $search_result['title_en']); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Amount Paid:</span>
                        <span class="font-bold text-indigo-600">₹<?php echo number_format($search_result['amount'], 2); ?></span>
                    </div>
                </div>

                <?php if ($search_result['payment_status'] === 'success' && !empty($search_result['download_token'])): ?>
                    <div class="pt-4 border-t">
                        <a href="download.php?token=<?php echo htmlspecialchars($search_result['download_token']); ?>" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-xl shadow transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-download"></i> Download Your Card
                        </a>
                    </div>
                <?php else: ?>
                    <div class="pt-4 border-t text-center">
                        <a href="payment.php" class="text-indigo-600 font-bold text-sm underline">Complete Payment</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
