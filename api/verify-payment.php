<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$order_id = intval($input['order_id'] ?? 0);
$payment_id = sanitize($input['razorpay_payment_id'] ?? 'pay_' . bin2hex(random_bytes(8)));
$razorpay_order_id = sanitize($input['razorpay_order_id'] ?? '');

if (!$order_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid order']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    echo json_encode(['success' => false, 'message' => 'Order not found']);
    exit;
}

// Update order as success & save payment record
$stmt_up = $pdo->prepare("UPDATE orders SET payment_status = 'success', razorpay_payment_id = ? WHERE id = ?");
$stmt_up->execute([$payment_id, $order_id]);

$stmt_pay = $pdo->prepare("INSERT INTO payments (order_id, razorpay_payment_id, razorpay_order_id, amount, currency, status, method) VALUES (?, ?, ?, ?, 'INR', 'captured', 'upi')");
$stmt_pay->execute([$order_id, $payment_id, $razorpay_order_id, $order['amount']]);

// Generate personalized card using PHP GD
$gen_path = generate_personalized_card($order_id);

// Fetch updated download token
$stmt_tok = $pdo->prepare("SELECT download_token FROM orders WHERE id = ?");
$stmt_tok->execute([$order_id]);
$token = $stmt_tok->fetchColumn();

// Store download token in download_tokens table
$expires = date('Y-m-d H:i:s', strtotime('+7 days'));
$stmt_dtok = $pdo->prepare("INSERT INTO download_tokens (order_id, token, expires_at) VALUES (?, ?, ?)");
$stmt_dtok->execute([$order_id, $token, $expires]);

echo json_encode([
    'success' => true,
    'download_token' => $token
]);
?>
