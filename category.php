<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/language.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query("SELECT * FROM categories WHERE status = 1 ORDER BY display_order ASC");
$categories = $stmt->fetchAll();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <h1 class="text-3xl sm:text-4xl font-black text-gray-900 mb-3"><?php echo __('select_category'); ?></h1>
        <p class="text-gray-600">अपनी पसंदीदा राजनीतिक पार्टी की श्रेणी चुनकर आकर्षक कार्ड डिज़ाइन देखें।</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <?php foreach ($categories as $cat): ?>
            <a href="cards.php?category=<?php echo htmlspecialchars($cat['slug']); ?>" class="group bg-white rounded-3xl p-6 shadow-md hover:shadow-2xl transition transform hover:-translate-y-2 border border-gray-100 flex flex-col justify-between">
                <div>
                    <div class="h-48 rounded-2xl bg-gradient-to-br from-orange-500/10 via-indigo-500/10 to-green-500/10 flex items-center justify-center mb-6 overflow-hidden relative">
                        <?php if (!empty($cat['image'])): ?>
                            <img src="<?php echo htmlspecialchars(get_image_url($cat['image'])); ?>" alt="" class="w-full h-full object-cover">
                        <?php else: ?>
                            <i class="fa-solid fa-flag text-6xl text-indigo-600 group-hover:scale-110 transition"></i>
                        <?php endif; ?>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 group-hover:text-indigo-600 transition">
                        <?php echo htmlspecialchars($current_lang === 'hi' ? $cat['name_hi'] : $cat['name_en']); ?>
                    </h3>
                    <p class="text-sm text-gray-600 mt-2">
                        <?php echo htmlspecialchars($current_lang === 'hi' ? $cat['description_hi'] : $cat['description_en']); ?>
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between text-indigo-600 font-bold text-sm">
                    <span><?php echo __('view_all'); ?></span>
                    <i class="fa-solid fa-arrow-right group-hover:translate-x-2 transition"></i>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
