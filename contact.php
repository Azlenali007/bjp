<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/language.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$whatsapp_number = get_setting('whatsapp_number', '+919876543210');
$contact_email = get_setting('contact_email', 'support@politicalcards.local');
$contact_phone = get_setting('contact_phone', '+91 98765 43210');
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-3xl shadow-xl border p-8 sm:p-12">
        <h1 class="text-3xl font-black text-gray-900 mb-4">Contact Support</h1>
        <p class="text-gray-600 mb-8">Have questions or need assistance with your card order? Reach out to our 24/7 support team.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <div class="bg-slate-50 p-6 rounded-2xl border flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-green-100 text-green-600 flex items-center justify-center text-2xl shrink-0">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-lg">WhatsApp Chat</h3>
                    <p class="text-sm text-gray-600 mt-0.5"><?php echo htmlspecialchars($whatsapp_number); ?></p>
                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $whatsapp_number); ?>" target="_blank" class="text-xs font-bold text-green-600 hover:underline mt-2 inline-block">Chat instantly &rarr;</a>
                </div>
            </div>

            <div class="bg-slate-50 p-6 rounded-2xl border flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl shrink-0">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-lg">Email Support</h3>
                    <p class="text-sm text-gray-600 mt-0.5"><?php echo htmlspecialchars($contact_email); ?></p>
                    <a href="mailto:<?php echo htmlspecialchars($contact_email); ?>" class="text-xs font-bold text-indigo-600 hover:underline mt-2 inline-block">Send email &rarr;</a>
                </div>
            </div>
        </div>

        <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-6 text-sm text-indigo-900">
            <strong>Note:</strong> Please include your Order ID or registered Mobile Number when contacting support for faster resolution.
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
