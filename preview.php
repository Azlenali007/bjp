<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/language.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$card_id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT c.*, cat.name_hi as cat_hi, cat.name_en as cat_en FROM card_designs c JOIN categories cat ON c.category_id = cat.id WHERE c.id = ? AND c.status = 1");
$stmt->execute([$card_id]);
$card = $stmt->fetch();

if (!$card) {
    echo '<div class="max-w-7xl mx-auto px-4 py-20 text-center"><h2 class="text-2xl font-bold text-red-600 mb-4">Card Design Not Found</h2><a href="index.php" class="bg-indigo-600 text-white px-6 py-2 rounded-xl">Go Home</a></div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}
?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <a href="cards.php?category=..." class="text-sm font-bold text-indigo-600 hover:text-indigo-700 flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> Back to Gallery
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border grid grid-cols-1 md:grid-cols-2 gap-8 p-8">
        <div class="bg-slate-100 rounded-2xl p-4 flex items-center justify-center aspect-[4/5] overflow-hidden">
            <img src="<?php echo htmlspecialchars(get_image_url($card['background_image'])); ?>" alt="" class="max-h-full rounded-xl shadow-lg object-contain">
        </div>

        <div class="flex flex-col justify-between space-y-6">
            <div>
                <span class="bg-indigo-50 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                    <?php echo htmlspecialchars($current_lang === 'hi' ? $card['cat_hi'] : $card['cat_en']); ?>
                </span>
                <h1 class="text-3xl font-black text-gray-900 mt-3">
                    <?php echo htmlspecialchars($current_lang === 'hi' ? $card['title_hi'] : $card['title_en']); ?>
                </h1>
                <p class="text-gray-600 mt-3 text-sm leading-relaxed">
                    This professional custom political card template allows you to personalize your photograph and name in high definition.
                </p>

                <div class="mt-6 space-y-3 bg-slate-50 p-4 rounded-2xl border">
                    <div class="flex items-center gap-3 text-sm text-gray-700">
                        <i class="fa-solid fa-check text-green-600"></i>
                        <span>High Resolution HD PNG Output</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm text-gray-700">
                        <i class="fa-solid fa-check text-green-600"></i>
                        <span>Custom Name & Photo Positioning</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm text-gray-700">
                        <i class="fa-solid fa-check text-green-600"></i>
                        <span>Instant Download After Payment Verification</span>
                    </div>
                </div>
            </div>

            <div>
                <a href="details.php?card_id=<?php echo $card['id']; ?>" class="w-full bg-gradient-to-r from-orange-600 via-indigo-600 to-green-600 text-white font-bold py-4 px-6 rounded-2xl shadow-xl hover:opacity-95 transition flex items-center justify-center gap-3 text-lg">
                    <span>Select This Card & Proceed</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
