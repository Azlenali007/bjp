<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/language.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
$site_name = get_setting('site_name', 'Political Card Maker');
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-3xl shadow-xl border p-8 sm:p-12 space-y-6 text-gray-700">
        <h1 class="text-3xl font-black text-gray-900"><?php echo __('privacy_policy'); ?></h1>
        <p class="text-xs text-gray-500">Last updated: <?php echo date('F d, Y'); ?></p>

        <div class="space-y-4 text-sm leading-relaxed">
            <h2 class="text-xl font-bold text-gray-900 pt-4">1. Information We Collect</h2>
            <p>When you use <?php echo htmlspecialchars($site_name); ?>, we collect the information you voluntarily provide, including your full name, mobile number, and uploaded photographs, solely for the purpose of generating your customized personal card graphic.</p>

            <h2 class="text-xl font-bold text-gray-900 pt-4">2. Data Retention & Security</h2>
            <p>Uploaded photographs and generated files are stored securely and retained for a limited period (default 30 days) after which they are automatically purged in accordance with our data privacy guidelines. Transaction and payment records are retained securely as required by financial regulations.</p>

            <h2 class="text-xl font-bold text-gray-900 pt-4">3. Third-Party Payments</h2>
            <p>All payments are processed securely through Razorpay. We do not store or process sensitive credit/debit card or UPI PIN information on our servers.</p>

            <h2 class="text-xl font-bold text-gray-900 pt-4">4. Independent Platform Disclaimer</h2>
            <p><?php echo htmlspecialchars($site_name); ?> is an independent third-party custom graphic generation platform. It is not affiliated with, endorsed by, or representing any political party or government entity.</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
