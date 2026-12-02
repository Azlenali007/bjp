<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/language.php';
require_once __DIR__ . '/includes/functions.php';

$order_id = $_SESSION['pending_order_id'] ?? 0;
if (!$order_id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT o.*, c.title_hi, c.title_en, c.background_image FROM orders o JOIN card_designs c ON o.card_design_id = c.id WHERE o.id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit;
}

$razorpay_key_id = get_setting('razorpay_key_id', 'rzp_test_mockkeyid');
$site_name = get_setting('site_name', 'Political Card Maker');

require_once __DIR__ . '/includes/header.php';
?>

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-3xl shadow-xl border overflow-hidden p-8">
        <div class="text-center mb-8">
            <span class="bg-indigo-50 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Step 3 of 3</span>
            <h1 class="text-3xl font-black text-gray-900 mt-2"><?php echo __('order_summary'); ?></h1>
            <p class="text-gray-600 text-sm mt-1">Review your order details and complete secure payment to generate your HD card.</p>
        </div>

        <div class="bg-slate-50 rounded-2xl p-6 mb-8 border space-y-4">
            <div class="flex items-center gap-4 pb-4 border-b">
                <img src="<?php echo htmlspecialchars(get_image_url($order['background_image'])); ?>" alt="" class="w-16 h-20 object-cover rounded-xl shadow">
                <div>
                    <span class="text-xs font-bold text-indigo-600 uppercase">Selected Card</span>
                    <h3 class="font-black text-gray-900 text-lg"><?php echo htmlspecialchars($current_lang === 'hi' ? $order['title_hi'] : $order['title_en']); ?></h3>
                    <span class="text-xs text-gray-500">Order ID: <?php echo htmlspecialchars($order['order_uuid']); ?></span>
                </div>
            </div>

            <div class="space-y-2 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Customer Name:</span>
                    <span class="font-bold text-gray-900"><?php echo htmlspecialchars($order['customer_name']); ?></span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Mobile Number:</span>
                    <span class="font-bold text-gray-900"><?php echo htmlspecialchars($order['mobile']); ?></span>
                </div>
                <div class="flex justify-between text-lg font-black text-gray-950 pt-3 border-t">
                    <span>Total Amount:</span>
                    <span class="text-indigo-600">₹<?php echo number_format($order['amount'], 2); ?></span>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <button id="rzp-button" class="w-full bg-gradient-to-r from-orange-600 via-indigo-600 to-green-600 text-white font-bold py-4 px-6 rounded-2xl shadow-xl hover:opacity-95 transition flex items-center justify-center gap-3 text-lg">
                <i class="fa-solid fa-lock"></i>
                <span><?php echo __('pay_with_razorpay'); ?> (₹<?php echo number_format($order['amount'], 2); ?>)</span>
            </button>
            <p class="text-center text-xs text-gray-500">Secured by Razorpay. UPI, Credit/Debit Cards, NetBanking supported.</p>
        </div>

        <?php if (get_setting('testing_gateway_enabled', '0') == '1'): ?>
            <div class="mt-8 pt-6 border-t border-dashed border-orange-300 bg-orange-50 p-6 rounded-2xl">
                <div class="flex items-center gap-2 text-orange-800 font-bold mb-2">
                    <i class="fa-solid fa-flask"></i> Internal Testing Gateway (Simulated Payments)
                </div>
                <p class="text-xs text-gray-600 mb-4">Test card photo uploads, text positioning, preview, and HD PNG card generation without making a real payment.</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <button onclick="processTestPayment('success')" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-xl text-sm shadow transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-check"></i> Simulate Success
                    </button>
                    <button onclick="processTestPayment('failed')" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-xl text-sm shadow transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation"></i> Simulate Fail
                    </button>
                    <button onclick="processTestPayment('pending')" class="bg-amber-600 hover:bg-amber-700 text-white font-bold py-3 px-4 rounded-xl text-sm shadow transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-clock"></i> Simulate Pending
                    </button>
                </div>
            </div>
            <script>
            function processTestPayment(status) {
                Swal.fire({
                    title: 'Processing Test Payment...',
                    text: 'Simulating ' + status + ' transaction',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                fetch('api/verify-payment.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        order_id: <?php echo $order['id']; ?>,
                        gateway: 'testing'
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Test Payment Successful!',
                            text: 'Card generated successfully.',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = 'download.php?token=' + data.download_token;
                        });
                    } else {
                        Swal.fire('Test Payment Result', data.message || 'Simulated payment outcome received.', 'info');
                    }
                });
            }
            </script>
        <?php endif; ?>
    </div>
</div>

<!-- Razorpay Checkout SDK -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('rzp-button').onclick = function(e){
    // Create Razorpay Order via AJAX API
    fetch('api/create-order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ order_id: <?php echo $order['id']; ?> })
    })
    .then(response => response.json())
    .then(data => {
        if (!data.success) {
            Swal.fire('Error', data.message || 'Failed to initialize payment', 'error');
            return;
        }

        var options = {
            "key": "<?php echo $razorpay_key_id; ?>",
            "amount": data.amount,
            "currency": "INR",
            "name": "<?php echo htmlspecialchars($site_name); ?>",
            "description": "Political Card Generation",
            "order_id": data.razorpay_order_id,
            "handler": function (response){
                // Verify payment on server
                fetch('api/verify-payment.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        order_id: <?php echo $order['id']; ?>,
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_signature: response.razorpay_signature
                    })
                })
                .then(res => res.json())
                .then(verifyData => {
                    if (verifyData.success) {
                        window.location.href = 'download.php?token=' + verifyData.download_token;
                    } else {
                        Swal.fire('Verification Failed', verifyData.message || 'Payment verification failed', 'error');
                    }
                });
            },
            "prefill": {
                "name": "<?php echo htmlspecialchars($order['customer_name']); ?>",
                "contact": "<?php echo htmlspecialchars($order['mobile']); ?>"
            },
            "theme": {
                "color": "#4f46e5"
            }
        };
        var rzp = new Razorpay(options);
        rzp.open();
    });
    e.preventDefault();
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
