<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/language.php';
require_once __DIR__ . '/functions.php';

$site_name = get_setting('site_name', 'Political Card Maker');
$site_tagline = get_setting('site_tagline', 'अपनी पसंद की पार्टी का कार्ड बनाएं');
$whatsapp_number = get_setting('whatsapp_number', '+919876543210');
$hindi_enabled = get_setting('hindi_enabled', '1') == '1';
$english_enabled = get_setting('english_enabled', '1') == '1';
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($site_name); ?> - <?php echo htmlspecialchars($site_tagline); ?></title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col antialiased">

    <!-- Top Header -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Logo & Brand -->
            <a href="index.php" class="flex items-center gap-3 group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-orange-600 via-indigo-600 to-green-600 flex items-center justify-center text-white shadow-lg group-hover:scale-105 transition">
                    <i class="fa-solid fa-pen-nib text-xl"></i>
                </div>
                <div>
                    <span class="text-2xl font-black bg-gradient-to-r from-orange-600 via-indigo-600 to-green-600 bg-clip-text text-transparent">
                        <?php echo htmlspecialchars($site_name); ?>
                    </span>
                    <span class="block text-xs text-gray-500 font-medium">
                        <?php echo htmlspecialchars($site_tagline); ?>
                    </span>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-2">
                <a href="index.php" class="px-4 py-2 rounded-xl text-sm font-semibold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 transition">
                    <i class="fa-solid fa-house mr-1.5"></i> <?php echo __('home'); ?>
                </a>
                <a href="cards.php?category=bjp" class="px-4 py-2 rounded-xl text-sm font-semibold text-gray-700 hover:text-orange-600 hover:bg-orange-50 transition">
                    <i class="fa-solid fa-flag mr-1.5 text-orange-600"></i> <?php echo __('bjp'); ?>
                </a>
                <a href="cards.php?category=congress" class="px-4 py-2 rounded-xl text-sm font-semibold text-gray-700 hover:text-sky-600 hover:bg-sky-50 transition">
                    <i class="fa-solid fa-hand mr-1.5 text-sky-600"></i> <?php echo __('congress'); ?>
                </a>
                <a href="cards.php?category=other" class="px-4 py-2 rounded-xl text-sm font-semibold text-gray-700 hover:text-purple-600 hover:bg-purple-50 transition">
                    <i class="fa-solid fa-star mr-1.5 text-purple-600"></i> <?php echo __('other'); ?>
                </a>
            </nav>

            <!-- Right Actions: Language & Admin Login -->
            <div class="flex items-center gap-3">
                <!-- Language Switcher -->
                <div class="flex bg-gray-100 p-1 rounded-xl">
                    <?php if ($hindi_enabled): ?>
                        <a href="?lang=hi" class="px-3 py-1.5 rounded-lg text-xs font-bold transition <?php echo $current_lang === 'hi' ? 'bg-indigo-600 text-white shadow' : 'text-gray-600 hover:text-gray-900'; ?>">
                            हिन्दी
                        </a>
                    <?php endif; ?>
                    <?php if ($english_enabled): ?>
                        <a href="?lang=en" class="px-3 py-1.5 rounded-lg text-xs font-bold transition <?php echo $current_lang === 'en' ? 'bg-indigo-600 text-white shadow' : 'text-gray-600 hover:text-gray-900'; ?>">
                            English
                        </a>
                    <?php endif; ?>
                </div>

                <a href="contact.php" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 transition">
                    <i class="fa-solid fa-circle-question text-indigo-600"></i> <?php echo __('support'); ?>
                </a>

                <a href="admin/login.php" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-md transition">
                    <i class="fa-solid fa-lock"></i> <?php echo __('admin_login'); ?>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Wrapper -->
    <main class="flex-grow">
