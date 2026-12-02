<?php
require_once __DIR__ . '/../includes/admin-header.php';

$customers = $pdo->query("SELECT * FROM customers ORDER BY id DESC")->fetchAll();
?>

<div class="bg-white rounded-3xl shadow-sm border overflow-hidden">
    <div class="p-6 border-b">
        <h3 class="text-lg font-bold text-gray-900">Customer Records</h3>
        <p class="text-xs text-gray-500 mt-1">Automatically recorded customers from order placements.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50 uppercase text-xs text-gray-700">
                <tr>
                    <th class="p-4">Customer Name</th>
                    <th class="p-4">Mobile Number</th>
                    <th class="p-4">Total Orders</th>
                    <th class="p-4">Registered Date</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($customers as $cust): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="p-4 font-bold text-gray-900"><?php echo htmlspecialchars($cust['name']); ?></td>
                        <td class="p-4 font-semibold text-gray-700"><?php echo htmlspecialchars($cust['mobile']); ?></td>
                        <td class="p-4"><span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold"><?php echo $cust['total_orders']; ?></span></td>
                        <td class="p-4 text-xs"><?php echo $cust['created_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
