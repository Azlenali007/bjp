<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
require_admin_login();

$admin = get_current_admin();
$site_name = get_setting('site_name', 'Political Card Maker');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?php echo htmlspecialchars($site_name); ?></title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex antialiased" x-data="{ mobileSidebarOpen: false }">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="mobileSidebarOpen" @click="mobileSidebarOpen = false" class="fixed inset-0 z-40 bg-black/50 lg:hidden" x-transition.opacity></div>

    <!-- Mobile Sidebar Drawer -->
    <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-300 flex flex-col shadow-2xl lg:hidden transform transition-transform duration-300"
           x-show="mobileSidebarOpen"
           x-transition:enter="transition ease-out duration-300"
           x-transition:enter-start="-translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-300"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="-translate-x-full">
        <div class="h-20 bg-slate-950 flex items-center justify-between px-6 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-orange-600 via-indigo-600 to-green-600 flex items-center justify-center text-white font-bold">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <span class="text-white font-bold block text-sm">Admin Panel</span>
                    <span class="text-xs text-slate-400"><?php echo htmlspecialchars($admin['name']); ?></span>
                </div>
            </div>
            <button @click="mobileSidebarOpen = false" class="text-slate-400 hover:text-white p-2">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <nav class="flex-grow p-4 space-y-1.5 overflow-y-auto text-sm">
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-chart-pie w-5"></i> Dashboard
            </a>
            <a href="categories.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-folder-tree w-5"></i> Categories
            </a>
            <a href="card-designs.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo in_array(basename($_SERVER['PHP_SELF']), ['card-designs.php', 'card-editor.php']) ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-id-card w-5"></i> Card Designs & Editor
            </a>
            <a href="pricing.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'pricing.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-tags w-5"></i> Pricing Management
            </a>
            <a href="orders.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-cart-shopping w-5"></i> Orders
            </a>
            <a href="payments.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'payments.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-credit-card w-5"></i> Payments & Razorpay
            </a>
            <a href="customers.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-users w-5"></i> Customers
            </a>
            <a href="settings.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-gear w-5"></i> Website Settings
            </a>
            <a href="languages.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'languages.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-language w-5"></i> Languages
            </a>
            <a href="razorpay.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'razorpay.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-wallet w-5"></i> Razorpay Gateway
            </a>
            <a href="profile.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-user-shield w-5"></i> Admin Profile
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800">
            <a href="../index.php" target="_blank" class="flex items-center justify-center gap-2 w-full bg-slate-800 hover:bg-slate-700 text-white py-2.5 rounded-xl text-sm font-semibold transition mb-2">
                <i class="fa-solid fa-globe"></i> Visit Website
            </a>
            <a href="logout.php" class="flex items-center justify-center gap-2 w-full bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white py-2.5 rounded-xl text-sm font-semibold transition">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </div>
    </aside>

    <!-- Desktop Admin Sidebar -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden lg:flex shadow-xl shrink-0">
        <div class="h-20 bg-slate-950 flex items-center px-6 gap-3 border-b border-slate-800">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-orange-600 via-indigo-600 to-green-600 flex items-center justify-center text-white font-bold">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <span class="text-white font-bold block text-sm">Admin Panel</span>
                <span class="text-xs text-slate-400"><?php echo htmlspecialchars($admin['name']); ?></span>
            </div>
        </div>

        <nav class="flex-grow p-4 space-y-1.5 overflow-y-auto text-sm">
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-chart-pie w-5"></i> Dashboard
            </a>
            <a href="categories.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-folder-tree w-5"></i> Categories
            </a>
            <a href="card-designs.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo in_array(basename($_SERVER['PHP_SELF']), ['card-designs.php', 'card-editor.php']) ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-id-card w-5"></i> Card Designs & Editor
            </a>
            <a href="pricing.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'pricing.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-tags w-5"></i> Pricing Management
            </a>
            <a href="orders.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-cart-shopping w-5"></i> Orders
            </a>
            <a href="payments.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'payments.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-credit-card w-5"></i> Payments & Razorpay
            </a>
            <a href="customers.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-users w-5"></i> Customers
            </a>
            <a href="settings.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-gear w-5"></i> Website Settings
            </a>
            <a href="languages.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'languages.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-language w-5"></i> Languages
            </a>
            <a href="razorpay.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'razorpay.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-wallet w-5"></i> Razorpay Gateway
            </a>
            <a href="profile.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'bg-indigo-600 text-white font-semibold' : ''; ?>">
                <i class="fa-solid fa-user-shield w-5"></i> Admin Profile
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800">
            <a href="../index.php" target="_blank" class="flex items-center justify-center gap-2 w-full bg-slate-800 hover:bg-slate-700 text-white py-2.5 rounded-xl text-sm font-semibold transition mb-2">
                <i class="fa-solid fa-globe"></i> Visit Website
            </a>
            <a href="logout.php" class="flex items-center justify-center gap-2 w-full bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white py-2.5 rounded-xl text-sm font-semibold transition">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </div>
    </aside>

    <!-- Main Admin Content Area -->
    <div class="flex-grow flex flex-col min-w-0">
        <header class="bg-white shadow-sm h-20 flex items-center justify-between px-6 lg:px-8 border-b">
            <div class="flex items-center gap-4">
                <button @click="mobileSidebarOpen = true" class="lg:hidden text-gray-700 hover:text-indigo-600 p-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <h1 class="text-lg lg:text-xl font-bold text-gray-800">
                    <?php 
                    $page_titles = [
                        'dashboard.php' => 'Dashboard Statistics',
                        'categories.php' => 'Category Management',
                        'card-designs.php' => 'Card Designs Management',
                        'card-editor.php' => 'Visual Card Editor & Position Manager',
                        'pricing.php' => 'Card Pricing Management',
                        'orders.php' => 'Customer Orders',
                        'payments.php' => 'Payment Records',
                        'customers.php' => 'Customer Records',
                        'settings.php' => 'Website Settings',
                        'languages.php' => 'Language Settings',
                        'razorpay.php' => 'Razorpay Gateway Settings',
                        'profile.php' => 'Admin Profile'
                    ];
                    echo $page_titles[basename($_SERVER['PHP_SELF'])] ?? 'Admin Panel';
                    ?>
                </h1>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <span class="block text-sm font-bold text-gray-800"><?php echo htmlspecialchars($admin['name']); ?></span>
                    <span class="block text-xs text-gray-500"><?php echo htmlspecialchars($admin['email']); ?></span>
                </div>
                <div class="w-10 h-10 rounded-full bg-indigo-600 text-white font-bold flex items-center justify-center">
                    <?php echo strtoupper(substr($admin['name'], 0, 1)); ?>
                </div>
            </div>
        </header>

        <main class="p-6 lg:p-8 flex-grow">
