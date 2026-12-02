<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/language.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
$site_name = get_setting('site_name', 'Political Card Maker');
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-3xl shadow-xl border p-8 sm:p-12 space-y-6 text-gray-700">
        <h1 class="text-3xl font-black text-gray-900"><?php echo __('terms'); ?></h1>
        <p class="text-xs text-gray-500">Last updated: <?php echo date('F d, Y'); ?></p>

        <div class="space-y-4 text-sm leading-relaxed">
            <h2 class="text-xl font-bold text-gray-900 pt-4">1. Acceptance of Terms</h2>
            <p>By accessing and using <?php echo htmlspecialchars($site_name); ?>, you agree to be bound by these Terms and Conditions.</p>

            <h2 class="text-xl font-bold text-gray-900 pt-4">2. Nature of Service</h2>
            <p>This platform provides customized graphic card generation based on user input. Generated cards are for personal supporter display and do not constitute official party membership cards, voter IDs, or government credentials.</p>

            <h2 class="text-xl font-bold text-gray-900 pt-4">3. User Responsibility</h2>
            <p>Users are solely responsible for the accuracy of the name and photograph provided. Users agree not to upload offensive, copyrighted, or unauthorized imagery.</p>

            <h2 class="text-xl font-bold text-gray-900 pt-4">4. Refund Policy</h2>
            <p>Due to the instant digital generation nature of custom graphics, fees are non-refundable once the card has been successfully generated and delivered.</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
