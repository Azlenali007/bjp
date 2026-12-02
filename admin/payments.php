<?php
require_once __DIR__ . '/../includes/admin-header.php';

$filter = $_GET['filter'] ?? 'all';
$query = "SELECT p.*, o.customer_name, o.mobile FROM payments p JOIN orders o ON p.order_id = o.id";
if ($filter === 'real') {
    $query .= " WHERE (p.is_test = 0 OR p.is_test IS NULL)";
} elseif ($filter === 'test') {
    $query .= " WHERE p.is_test = 1";
}
$query .= " ORDER BY p.id DESC";

$payments = $pdo->query($query)->fetchAll();
?>

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-3xl shadow-sm border">
        <div>
            <h3 class="text-lg font-bold text-gray-900">Payment Records & Gateways</h3>
            <p class="text-xs text-gray-500 mt-1">Manage verified Razorpay transactions and Internal Testing Gateway simulations.</p>
        </div>
        <div class="flex gap-2">
            <a href="payments.php?filter=all" class="px-4 py-2 rounded-xl text-xs font-bold transition <?php echo $filter === 'all' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">All Payments</a>
            <a href="payments.php?filter=real" class="px-4 py-2 rounded-xl text-xs font-bold transition <?php echo $filter === 'real' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">Real Razorpay</a>
            <a href="payments.php?filter=test" class="px-4 py-2 rounded-xl text-xs font-bold transition <?php echo $filter === 'test' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">Testing Gateway</a>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 uppercase text-xs text-gray-700">
                    <tr>
                        <th class="p-4">Payment ID / Gateway</th>
                        <th class="p-4">Customer</th>
                        <th class="p-4">Amount</th>
                        <th class="p-4">Type</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if (empty($payments)): ?>
                        <tr><td colspan="6" class="p-8 text-center text-gray-400">No payment records found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($payments as $pay): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="p-4">
                                    <span class="font-mono text-xs font-bold text-indigo-600 block"><?php echo htmlspecialchars($pay['razorpay_payment_id']); ?></span>
                                    <span class="text-xs text-gray-400 uppercase"><?php echo htmlspecialchars($pay['gateway'] ?? 'razorpay'); ?></span>
                                </td>
                                <td class="p-4">
                                    <span class="font-bold text-gray-900 block"><?php echo htmlspecialchars($pay['customer_name']); ?></span>
                                    <span class="text-xs text-gray-500"><?php echo htmlspecialchars($pay['mobile']); ?></span>
                                </td>
                                <td class="p-4 font-bold text-gray-900">₹<?php echo number_format($pay['amount'], 2); ?></td>
                                <td class="p-4">
                                    <?php if ($pay['is_test'] == 1): ?>
                                        <span class="bg-orange-100 text-orange-700 font-bold px-2.5 py-1 rounded-full text-xs">TEST GATEWAY</span>
                                    <?php else: ?>
                                        <span class="bg-green-100 text-green-700 font-bold px-2.5 py-1 rounded-full text-xs">REAL RAZORPAY</span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4"><span class="bg-green-100 text-green-700 font-bold px-3 py-1 rounded-full text-xs"><?php echo ucfirst($pay['status']); ?></span></td>
                                <td class="p-4 text-xs"><?php echo $pay['created_at']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
