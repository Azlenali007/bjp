<?php
require_once __DIR__ . '/../includes/admin-header.php';

$payments = $pdo->query("SELECT p.*, o.customer_name, o.mobile FROM payments p JOIN orders o ON p.order_id = o.id ORDER BY p.id DESC")->fetchAll();
?>

<div class="bg-white rounded-3xl shadow-sm border overflow-hidden">
    <div class="p-6 border-b">
        <h3 class="text-lg font-bold text-gray-900">Payment Records & Razorpay Transactions</h3>
        <p class="text-xs text-gray-500 mt-1">Verified successful payment transactions securely captured through Razorpay.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50 uppercase text-xs text-gray-700">
                <tr>
                    <th class="p-4">Payment ID</th>
                    <th class="p-4">Razorpay Order ID</th>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Amount</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($payments as $pay): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="p-4 font-mono text-xs font-bold text-indigo-600"><?php echo htmlspecialchars($pay['razorpay_payment_id']); ?></td>
                        <td class="p-4 font-mono text-xs text-gray-500"><?php echo htmlspecialchars($pay['razorpay_order_id']); ?></td>
                        <td class="p-4">
                            <span class="font-bold text-gray-900 block"><?php echo htmlspecialchars($pay['customer_name']); ?></span>
                            <span class="text-xs text-gray-500"><?php echo htmlspecialchars($pay['mobile']); ?></span>
                        </td>
                        <td class="p-4 font-bold text-gray-900">₹<?php echo number_format($pay['amount'], 2); ?></td>
                        <td class="p-4"><span class="bg-green-100 text-green-700 font-bold px-3 py-1 rounded-full text-xs">Captured</span></td>
                        <td class="p-4 text-xs"><?php echo $pay['created_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
