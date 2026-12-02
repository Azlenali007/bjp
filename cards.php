<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/language.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$category_slug = $_GET['category'] ?? '';

if (!empty($category_slug)) {
    $stmt_cat = $pdo->prepare("SELECT * FROM categories WHERE slug = ? AND status = 1");
    $stmt_cat->execute([$category_slug]);
    $category = $stmt_cat->fetch();

    if ($category) {
        $stmt = $pdo->prepare("SELECT c.*, cat.name_hi as cat_hi, cat.name_en as cat_en FROM card_designs c JOIN categories cat ON c.category_id = cat.id WHERE c.category_id = ? AND c.status = 1 ORDER BY c.display_order ASC");
        $stmt->execute([$category['id']]);
        $cards = $stmt->fetchAll();
    } else {
        $cards = [];
    }
} else {
    $category = null;
    $stmt = $pdo->query("SELECT c.*, cat.name_hi as cat_hi, cat.name_en as cat_en FROM card_designs c JOIN categories cat ON c.category_id = cat.id WHERE c.status = 1 ORDER BY c.display_order ASC");
    $cards = $stmt->fetchAll();
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4 border-b pb-6">
        <div>
            <h1 class="text-3xl font-black text-gray-900">
                <?php echo $category ? htmlspecialchars($current_lang === 'hi' ? $category['name_hi'] : $category['name_en']) : __('view_all_designs'); ?>
            </h1>
            <p class="text-gray-600 mt-1">Select a design to preview and personalize with your photograph and name.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="category.php" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold px-4 py-2 rounded-xl text-sm transition">
                <i class="fa-solid fa-arrow-left mr-2"></i> All Categories
            </a>
        </div>
    </div>

    <?php if (empty($cards)): ?>
        <div class="text-center py-20 bg-white rounded-3xl shadow-sm border">
            <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                <i class="fa-solid fa-folder-open"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">No Designs Found</h3>
            <p class="text-gray-500 mb-6">No active card designs available in this category currently.</p>
            <a href="index.php" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700">Back to Home</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($cards as $card): ?>
                <div class="bg-white rounded-2xl p-4 shadow-sm hover:shadow-xl transition border group flex flex-col justify-between">
                    <div>
                        <div class="relative rounded-xl overflow-hidden mb-4 bg-gray-100 aspect-[4/5]">
                            <img src="<?php echo htmlspecialchars(get_image_url($card['thumbnail'])); ?>" alt="" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            <?php if ($card['is_new']): ?>
                                <span class="absolute top-3 left-3 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">NEW</span>
                            <?php endif; ?>
                            <?php if ($card['is_popular']): ?>
                                <span class="absolute top-3 right-3 bg-orange-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">POPULAR</span>
                            <?php endif; ?>
                        </div>
                        <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider"><?php echo htmlspecialchars($current_lang === 'hi' ? $card['cat_hi'] : $card['cat_en']); ?></span>
                        <h3 class="font-black text-gray-900 text-lg mt-1"><?php echo htmlspecialchars($current_lang === 'hi' ? $card['title_hi'] : $card['title_en']); ?></h3>
                    </div>
                    <div class="mt-4 pt-3 border-t flex items-center justify-between">
                        <span class="text-xs text-gray-500 font-medium">HD Graphic Template</span>
                        <a href="preview.php?id=<?php echo $card['id']; ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow transition flex items-center gap-2">
                            <span>Preview & Select</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
