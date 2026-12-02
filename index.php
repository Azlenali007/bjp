<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/language.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

// Fetch categories
$stmt_cat = $pdo->query("SELECT * FROM categories WHERE status = 1 ORDER BY display_order ASC");
$categories = $stmt_cat->fetchAll();

// Fetch popular card designs
$stmt_pop = $pdo->query("SELECT c.*, cat.name_hi as cat_hi, cat.name_en as cat_en FROM card_designs c JOIN categories cat ON c.category_id = cat.id WHERE c.is_popular = 1 AND c.status = 1 ORDER BY c.display_order ASC LIMIT 4");
$popular_cards = $stmt_pop->fetchAll();

// Fetch latest card designs
$stmt_lat = $pdo->query("SELECT c.*, cat.name_hi as cat_hi, cat.name_en as cat_en FROM card_designs c JOIN categories cat ON c.category_id = cat.id WHERE c.status = 1 ORDER BY c.created_at DESC LIMIT 4");
$latest_cards = $stmt_lat->fetchAll();
?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-orange-600 via-indigo-700 to-green-700 text-white py-16 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center relative z-10">
        <div class="space-y-6 text-center lg:text-left">
            <span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md px-4 py-2 rounded-full text-sm font-semibold text-orange-200 border border-white/20">
                <i class="fa-solid fa-sparkles"></i> 100% Custom Personalized Cards
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-tight">
                <?php echo __('hero_title'); ?>
            </h1>
            <p class="text-lg sm:text-xl text-orange-100 font-normal max-w-xl mx-auto lg:mx-0">
                <?php echo __('hero_subtitle'); ?>
            </p>
            <div class="flex flex-wrap justify-center lg:justify-start gap-4 pt-4">
                <a href="#categories" class="bg-white text-indigo-900 hover:bg-orange-50 font-bold px-8 py-4 rounded-2xl shadow-xl transition transform hover:-translate-y-1 flex items-center gap-3 text-lg">
                    <span><?php echo __('get_started'); ?></span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="track-order.php" class="bg-white/10 hover:bg-white/20 border border-white/30 text-white font-bold px-6 py-4 rounded-2xl backdrop-blur-md transition flex items-center gap-2 text-lg">
                    <i class="fa-solid fa-magnifying-glass"></i> <?php echo __('track_order'); ?>
                </a>
            </div>
        </div>

        <div class="relative flex justify-center">
            <div class="w-full max-w-md bg-white/10 backdrop-blur-xl p-4 rounded-3xl border border-white/20 shadow-2xl">
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-white/95 rounded-2xl p-3 text-gray-900 shadow-md">
                        <img src="public/assets/aistudio/76D8F9AB-3129-408D-84AA-A728F5B3AD01_d7dda52b.png" alt="Preview" class="rounded-xl w-full h-48 object-cover">
                        <div class="mt-2 text-center">
                            <span class="block text-xs font-bold text-orange-600">BJP Supporter</span>
                            <span class="block text-sm font-black text-gray-900">Aaris Ahmed</span>
                        </div>
                    </div>
                    <div class="bg-white/95 rounded-2xl p-3 text-gray-900 shadow-md transform translate-y-6">
                        <img src="public/assets/aistudio/76D8F9AB-3129-408D-84AA-A728F5B3AD01_d7dda52b.png" alt="Preview" class="rounded-xl w-full h-48 object-cover">
                        <div class="mt-2 text-center">
                            <span class="block text-xs font-bold text-sky-600">Congress Supporter</span>
                            <span class="block text-sm font-black text-gray-900">Aaris Ahmed</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section id="categories" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 flex items-center gap-3">
                <span class="w-2 h-8 bg-indigo-600 rounded-full inline-block"></span>
                <?php echo __('select_category'); ?>
            </h2>
            <p class="text-sm text-gray-600 mt-1">अपनी मनपसंद राजनीतिक पार्टी चुनें और शानदार डिज़ाइन देखें</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <?php foreach ($categories as $cat): ?>
            <a href="cards.php?category=<?php echo htmlspecialchars($cat['slug']); ?>" class="group bg-white rounded-3xl p-6 shadow-md hover:shadow-2xl transition transform hover:-translate-y-2 border border-gray-100 flex flex-col justify-between">
                <div>
                    <div class="h-40 rounded-2xl bg-gradient-to-br from-orange-500/10 via-indigo-500/10 to-green-500/10 flex items-center justify-center mb-6 overflow-hidden relative group-hover:scale-102 transition">
                        <?php if (!empty($cat['image'])): ?>
                            <img src="<?php echo htmlspecialchars(get_image_url($cat['image'])); ?>" alt="" class="w-full h-full object-cover rounded-2xl">
                        <?php else: ?>
                            <i class="fa-solid fa-flag text-5xl text-indigo-600 group-hover:scale-110 transition"></i>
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
</section>

<!-- Popular Card Designs -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 bg-white rounded-3xl shadow-sm my-8 border border-gray-100">
    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 flex items-center gap-3">
                <span class="w-2 h-8 bg-orange-600 rounded-full inline-block"></span>
                <?php echo __('popular_designs'); ?>
            </h2>
            <p class="text-sm text-gray-600 mt-1">सर्वाधिक पसंद किए जाने वाले कार्ड डिज़ाइन</p>
        </div>
        <a href="cards.php" class="text-sm font-bold text-indigo-600 hover:text-indigo-700 flex items-center gap-2">
            <span><?php echo __('view_all_designs'); ?></span>
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($popular_cards as $card): ?>
            <div class="bg-slate-50 rounded-2xl p-4 border border-gray-200/80 hover:shadow-xl transition group flex flex-col justify-between">
                <div>
                    <div class="relative rounded-xl overflow-hidden mb-4 bg-gray-200 aspect-[4/5]">
                        <img src="<?php echo htmlspecialchars($card['thumbnail']); ?>" alt="" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <?php if ($card['is_new']): ?>
                            <span class="absolute top-3 left-3 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">NEW</span>
                        <?php endif; ?>
                    </div>
                    <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider"><?php echo htmlspecialchars($current_lang === 'hi' ? $card['cat_hi'] : $card['cat_en']); ?></span>
                    <h3 class="font-black text-gray-900 text-lg mt-1 line-clamp-1"><?php echo htmlspecialchars($current_lang === 'hi' ? $card['title_hi'] : $card['title_en']); ?></h3>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-200 flex items-center justify-between">
                    <span class="text-xs text-gray-500 font-medium">HD Custom Card</span>
                    <a href="preview.php?id=<?php echo $card['id']; ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-xl shadow transition">
                        Select & Preview
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Trust Badges & WhatsApp Support -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="bg-white p-6 rounded-2xl shadow-sm border flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <h4 class="font-bold text-gray-900 text-base"><?php echo __('secure_payment'); ?></h4>
                <p class="text-xs text-gray-500">Razorpay 256-bit SSL encrypted secure gateway.</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <div>
                <h4 class="font-bold text-gray-900 text-base"><?php echo __('instant_download'); ?></h4>
                <p class="text-xs text-gray-500">Instant HD PNG generation after verified payment.</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-headset"></i>
            </div>
            <div>
                <h4 class="font-bold text-gray-900 text-base"><?php echo __('support_247'); ?></h4>
                <p class="text-xs text-gray-500">Dedicated assistance via WhatsApp & email.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
