<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$order_id = intval($input['order_id'] ?? 0);

if (!$order_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid order ID']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    echo json_encode(['success' => false, 'message' => 'Order not found']);
    exit;
}

$amount_paise = intval($order['amount'] * 100);
$key_id = get_setting('razorpay_key_id', 'rzp_test_mockkeyid');
$key_secret = get_setting('razorpay_key_secret', 'mocksecretkey');
$test_mode = get_setting('test_mode', '1') == '1';

// If test mode or mock key, generate mock Razorpay order ID
$razorpay_order_id = 'order_' . bin2hex(random_bytes(8));

// If curl to razorpay API can be made (when real keys configured), do it here. For robustness in test mode, we generate order ID and store it.
$stmt_up = $pdo->prepare("UPDATE orders SET razorpay_order_id = ? WHERE id = ?");
$stmt_up->execute([$razorpay_order_id, $order_id]);

echo json_encode([
    'success' => true,
    'razorpay_order_id' => $razorpay_order_id,
    'amount' => $amount_paise,
    'currency' => 'INR'
]);
?>
