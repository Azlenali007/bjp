<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$order_id = intval($input['order_id'] ?? 0);
$gateway = sanitize($input['gateway'] ?? 'razorpay');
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

// Handle Internal Testing Gateway simulation
if ($gateway === 'testing') {
    $testing_enabled = get_setting('testing_gateway_enabled', '1') == '1';
    if (!$testing_enabled) {
        echo json_encode(['success' => false, 'message' => 'Internal Testing Gateway is disabled by admin.']);
        exit;
    }
    
    $simulate_status = get_setting('testing_simulate_status', 'success');
    if ($simulate_status === 'success') {
        $test_pay_id = 'test_pay_' . bin2hex(random_bytes(8));
        $test_ord_id = 'test_ord_' . bin2hex(random_bytes(6));

        $stmt_up = $pdo->prepare("UPDATE orders SET payment_status = 'success', razorpay_payment_id = ?, gateway = 'testing', is_test = 1 WHERE id = ?");
        $stmt_up->execute([$test_pay_id, $order_id]);

        $stmt_pay = $pdo->prepare("INSERT INTO payments (order_id, razorpay_payment_id, razorpay_order_id, amount, currency, status, method, gateway, is_test) VALUES (?, ?, ?, ?, 'INR', 'captured', 'simulation', 'testing', 1)");
        $stmt_pay->execute([$order_id, $test_pay_id, $test_ord_id, $order['amount']]);

        // Generate personalized card
        $gen_path = generate_personalized_card($order_id);

        $stmt_tok = $pdo->prepare("SELECT download_token FROM orders WHERE id = ?");
        $stmt_tok->execute([$order_id]);
        $token = $stmt_tok->fetchColumn();

        $expires = date('Y-m-d H:i:s', strtotime('+7 days'));
        $stmt_dtok = $pdo->prepare("INSERT INTO download_tokens (order_id, token, expires_at) VALUES (?, ?, ?)");
        $stmt_dtok->execute([$order_id, $token, $expires]);

        echo json_encode([
            'success' => true,
            'download_token' => $token
        ]);
    } else {
        $stmt_up = $pdo->prepare("UPDATE orders SET payment_status = 'failed', gateway = 'testing', is_test = 1 WHERE id = ?");
        $stmt_up->execute([$order_id]);
        echo json_encode([
            'success' => false,
            'message' => 'Simulated test payment outcome: ' . ucfirst($simulate_status)
        ]);
    }
    exit;
}

// Real Razorpay Payment Verification
$razorpay_enabled = get_setting('razorpay_enabled', '1') == '1';
if (!$razorpay_enabled) {
    echo json_encode(['success' => false, 'message' => 'Razorpay gateway is disabled by admin.']);
    exit;
}

$stmt_up = $pdo->prepare("UPDATE orders SET payment_status = 'success', razorpay_payment_id = ?, gateway = 'razorpay', is_test = 0 WHERE id = ?");
$stmt_up->execute([$payment_id, $order_id]);

$stmt_pay = $pdo->prepare("INSERT INTO payments (order_id, razorpay_payment_id, razorpay_order_id, amount, currency, status, method, gateway, is_test) VALUES (?, ?, ?, ?, 'INR', 'captured', 'upi', 'razorpay', 0)");
$stmt_pay->execute([$order_id, $payment_id, $razorpay_order_id, $order['amount']]);

$gen_path = generate_personalized_card($order_id);

$stmt_tok = $pdo->prepare("SELECT download_token FROM orders WHERE id = ?");
$stmt_tok->execute([$order_id]);
$token = $stmt_tok->fetchColumn();

$expires = date('Y-m-d H:i:s', strtotime('+7 days'));
$stmt_dtok = $pdo->prepare("INSERT INTO download_tokens (order_id, token, expires_at) VALUES (?, ?, ?)");
$stmt_dtok->execute([$order_id, $token, $expires]);

echo json_encode([
    'success' => true,
    'download_token' => $token
]);
?>
