<?php
require_once __DIR__ . '/../includes/admin-header.php';

// Fetch statistics from MySQL / SQLite
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE is_test = 0 OR is_test IS NULL")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(amount) FROM orders WHERE payment_status = 'success' AND (is_test = 0 OR is_test IS NULL)")->fetchColumn() ?: 0;
$success_payments = $pdo->query("SELECT COUNT(*) FROM orders WHERE payment_status = 'success' AND (is_test = 0 OR is_test IS NULL)")->fetchColumn();
$pending_payments = $pdo->query("SELECT COUNT(*) FROM orders WHERE payment_status = 'pending' AND (is_test = 0 OR is_test IS NULL)")->fetchColumn();
$total_test_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE is_test = 1")->fetchColumn();
$total_categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$total_designs = $pdo->query("SELECT COUNT(*) FROM card_designs")->fetchColumn();
$total_downloads = $pdo->query("SELECT SUM(download_count) FROM orders WHERE is_test = 0 OR is_test IS NULL")->fetchColumn() ?: 0;
$total_customers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
?>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm border flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl font-bold">
            <i class="fa-solid fa-cart-shopping"></i>
        </div>
        <div>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Orders</span>
            <h2 class="text-3xl font-black text-gray-900 mt-1"><?php echo number_format($total_orders); ?></h2>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center text-2xl font-bold">
            <i class="fa-solid fa-indian-rupee-sign"></i>
        </div>
        <div>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Revenue</span>
            <h2 class="text-3xl font-black text-gray-900 mt-1">₹<?php echo number_format($total_revenue, 2); ?></h2>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center text-2xl font-bold">
            <i class="fa-solid fa-id-card"></i>
        </div>
        <div>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Card Designs</span>
            <h2 class="text-3xl font-black text-gray-900 mt-1"><?php echo number_format($total_designs); ?></h2>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl font-bold">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Customers</span>
            <h2 class="text-3xl font-black text-gray-900 mt-1"><?php echo number_format($total_customers); ?></h2>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <div class="bg-white p-6 rounded-3xl shadow-sm border">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Payment Statistics</h3>
        <div class="h-64 flex items-center justify-center">
            <canvas id="paymentChart"></canvas>
        </div>
    </div>

    <div class="bg-white p-6 rounded-3xl shadow-sm border">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Shortcuts</h3>
        <div class="grid grid-cols-2 gap-4">
            <a href="card-designs.php" class="bg-indigo-50 hover:bg-indigo-100 p-4 rounded-2xl text-indigo-700 font-bold flex flex-col items-center justify-center text-center transition">
                <i class="fa-solid fa-plus-circle text-2xl mb-2"></i>
                <span>Add New Card Design</span>
            </a>
            <a href="categories.php" class="bg-orange-50 hover:bg-orange-100 p-4 rounded-2xl text-orange-700 font-bold flex flex-col items-center justify-center text-center transition">
                <i class="fa-solid fa-folder-plus text-2xl mb-2"></i>
                <span>Manage Categories</span>
            </a>
            <a href="pricing.php" class="bg-green-50 hover:bg-green-100 p-4 rounded-2xl text-green-700 font-bold flex flex-col items-center justify-center text-center transition">
                <i class="fa-solid fa-tags text-2xl mb-2"></i>
                <span>Update Pricing</span>
            </a>
            <a href="settings.php" class="bg-purple-50 hover:bg-purple-100 p-4 rounded-2xl text-purple-700 font-bold flex flex-col items-center justify-center text-center transition">
                <i class="fa-solid fa-gear text-2xl mb-2"></i>
                <span>Website Settings</span>
            </a>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('paymentChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Successful Payments', 'Pending Payments'],
        datasets: [{
            data: [<?php echo $success_payments; ?>, <?php echo $pending_payments; ?>],
            backgroundColor: ['#10b981', '#f59e0b']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
