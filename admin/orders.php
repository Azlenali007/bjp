<?php
require_once __DIR__ . '/../includes/admin-header.php';

$orders = $pdo->query("SELECT o.*, c.title_en as card_title FROM orders o JOIN card_designs c ON o.card_design_id = c.id ORDER BY o.id DESC")->fetchAll();
?>

<div class="bg-white rounded-3xl shadow-sm border overflow-hidden">
    <div class="p-6 border-b flex justify-between items-center">
        <h3 class="text-lg font-bold text-gray-900">Customer Orders</h3>
        <span class="text-xs bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full font-bold">Total: <?php echo count($orders); ?></span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50 uppercase text-xs text-gray-700">
                <tr>
                    <th class="p-4">Order ID</th>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Card Design</th>
                    <th class="p-4">Amount</th>
                    <th class="p-4">Payment Status</th>
                    <th class="p-4">Date</th>
                    <th class="p-4 text-right">Card Preview</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($orders as $ord): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="p-4 font-mono text-xs font-bold text-gray-900"><?php echo htmlspecialchars($ord['order_uuid']); ?></td>
                        <td class="p-4">
                            <span class="font-bold text-gray-900 block"><?php echo htmlspecialchars($ord['customer_name']); ?></span>
                            <span class="text-xs text-gray-500"><?php echo htmlspecialchars($ord['mobile']); ?></span>
                        </td>
                        <td class="p-4 font-semibold text-gray-800"><?php echo htmlspecialchars($ord['card_title']); ?></td>
                        <td class="p-4 font-bold text-gray-900">₹<?php echo number_format($ord['amount'], 2); ?></td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo $ord['payment_status'] === 'success' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700'; ?>">
                                <?php echo ucfirst($ord['payment_status']); ?>
                            </span>
                        </td>
                        <td class="p-4 text-xs"><?php echo $ord['created_at']; ?></td>
                        <td class="p-4 text-right">
                            <?php if (!empty($ord['generated_card_path'])): ?>
                                <a href="../<?php echo htmlspecialchars($ord['generated_card_path']); ?>" target="_blank" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs px-3 py-1.5 rounded-lg shadow">View HD Card</a>
                            <?php else: ?>
                                <span class="text-xs text-gray-400">Pending</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
