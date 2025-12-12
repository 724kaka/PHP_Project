<?php
// Read news.csv data (this must happen before including slider.php)
$file = fopen('./news.csv', 'r');
if (!$file) {
    die('news.csv を開けませんでした。');
}

$news = [];

// Read the header row to get column names
$header = fgetcsv($file, 0, ',', '\\', '"');
// Find the indices of 'title', 'description', and 'image'
$title_col = array_search('title', $header);
$description_col = array_search('description', $header);
$image_col = array_search('image', $header);

while (($data = fgetcsv($file, 0, ',', '\\', '"')) !== false) {
    // Skip empty rows or rows that don't have enough columns
    if (empty($data[$title_col]) || empty($data[$image_col])) {
        continue;
    }
    $new = [
        'title' => $data[$title_col],
        'description' => isset($data[$description_col]) ? $data[$description_col] : '', // Get description, default to empty string if not found
        'image' => $data[$image_col],
    ];
    $news[] = $new;
}
fclose($file);

// Read items from CSV
$items_file = fopen('./items.csv', 'r');
if (!$items_file) {
    die('items.csv を開けませんでした。');
}

$items = [];
$items_header = fgetcsv($items_file, 0, ',', '\\', '"');
$id_col = array_search('id', $items_header);
$brand_col = array_search('brand', $items_header);
$category_col = array_search('category', $items_header);
$price_col = array_search('price', $items_header);
$image_col = array_search('image', $items_header);
$colors_col = array_search('colors', $items_header);
$sizes_col = array_search('sizes', $items_header);

while (($data = fgetcsv($items_file, 0, ',', '\\', '"')) !== false) {
    if (empty($data[$brand_col]) || empty($data[$image_col])) {
        continue;
    }
    $item = [
        'id' => $data[$id_col],
        'brand' => $data[$brand_col],
        'category' => $data[$category_col],
        'price' => $data[$price_col],
        'image' => $data[$image_col],
        'colors' => explode('|', $data[$colors_col]),
        'sizes' => explode('|', $data[$sizes_col])
    ];
    $items[] = $item;
}
fclose($items_file);

// Category mapping is no longer needed since we store actual category names

$categories = [
    ['name' => 'トップス','slug' => 'tops','sub-categories' => ['Tシャツ/カットソー','シャツ/ブラウス']],
    ['name' => 'ジャケット/アウター','slug' => 'jacket/outer','sub-categories' => ['テーラードジャケット','ノーカラージャケット']],
    ['name' => 'パンツ','slug' => 'pants','sub-categories' => ['その他パンツ','デニムパンツ', 'カーゴパンツ', 'チノパンツ', 'スウェットパンツ', 'スラックス']],
    ['name' => 'オールインワン','slug' => 'all-in-one','sub-categories' => ['サロペット/オーバーオール','つなぎ/オールインワン']],
    ['name' => 'スカート','slug' => 'skirt','sub-categories' => ['スカート']],
    ['name' => 'ワンピース/ドレス','slug' => 'one-piece/dress','sub-categories' => ['ワンピース','ドレス']],
    ['name' => 'ファッション雑貨','slug' => 'fashion-goods','sub-categories' => ['マフラー/ショール','手袋']],
    ['name' => '財布/小物','slug' => 'wallet-accessories','sub-categories' => ['財布','キーケース/キーアクセサリー']],
    ['name' => '時計','slug' => 'watch','sub-categories' => ['アナログ腕時計','デジタル腕時計']],
    ['name' => 'ヘアアクセサリー','slug' => 'hair-accessories','sub-categories' => ['ヘアゴム','カチューシャ']],
    ['name' => 'アクセサリー','slug' => 'accessories','sub-categories' => ['ネックレス','ピアス（両耳用）']],
    ['name' => 'アンダーウェア','slug' => 'underwear','sub-categories' => ['ブラジャー','ショーツ']],
    ['name' => 'レッグウェア','slug' => 'leg-wear','sub-categories' => ['ソックス/靴下','タイツ/ストッキング']],
    ['name' => 'ルームウェア','slug' => 'room-wear','sub-categories' => ['ルームウェア/パジャマ','その他ルームウェア']],
    ['name' => '帽子','slug' => 'hats','sub-categories' => ['キャップ','ハット']],
    ['name' => 'インテリア','slug' => 'interior','sub-categories' => ['クッション/クッションカバー','ブランケット']],
    ['name' => '食器/キッチン','slug' => 'tableware-kitchen','sub-categories' => ['グラス/マグカップ/タンブラー','エプロン']],
];

function formatPrice($price) {
    return number_format($price);
}

// Get featured items (first 8 items for featured section)
$featured_items = array_slice($items, 0, 8);

// Get sale items (items with price < 5000)
$sale_items = array_filter($items, function($item) {
    return $item['price'] < 5000;
});
$sale_items = array_slice($sale_items, 0, 12);

// Get new arrivals (last 6 items)
$new_arrivals = array_slice($items, -6);
?>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Top Bar Section -->
    <header class="top-bar">
        <div class="top-bar-left">
            <div class="logo">ZOZOTOWN</div>
            <form class="search-bar" method="GET" action="search.php">
                <i class="fas fa-search"></i>
                <input type="text" name="q" placeholder="すべてのアイテムから探す">
            </form>
        </div>
        <div class="top-bar-right">
            <a href="#" class="icon-link"><i class="fas fa-user"></i> ログイン</a>
            <a href="#" class="icon-link"><i class="fas fa-heart"></i></a>
            <a href="#" class="icon-link"><i class="fas fa-shopping-cart"></i></a>
            <a href="#" class="icon-link"><i class="fas fa-bars"></i></a>
        </div>
    </header>
    <main>

        <!-- Include the slider content from slider.php -->
        <?php include 'slider.php'; ?>

        <!-- Main Content Area with Sidebar -->
        <div class="main-content-area">
            <aside class="category-sidebar">
                <h2>カテゴリーから探す</h2>
                <ul class="category-list">
                    <?php foreach ($categories as $category): ?>
                        <li class="has-sub-categories">
                            <a href="/categories/<?= htmlspecialchars($category['slug']) ?>">
                                <?= htmlspecialchars($category['name']) ?>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                            <?php if (!empty($category['sub-categories'])): ?>
                                <div class="sub-category-popover">
                                    <ul class="sub-category-list">
                                        <?php foreach ($category['sub-categories'] as $subCategory): ?>
                                            <li><a href="/categories/<?= htmlspecialchars($category['slug']) ?>/<?= htmlspecialchars($subCategory) ?>"><?= htmlspecialchars($subCategory) ?></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </aside>

            <div class="main-content">
                <!-- Featured Items Section -->
                <section class="product-section">
                    <div class="section-header">
                        <h2>注目アイテム</h2>
                        <a href="#" class="view-all">すべて見る <i class="fas fa-chevron-right"></i></a>
                    </div>
                    <div class="product-grid">
                        <?php foreach ($featured_items as $item): ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['brand']) ?>">
                                    <div class="product-overlay">
                                        <button class="quick-view-btn">クイックビュー</button>
                                        <button class="wishlist-btn"><i class="fas fa-heart"></i></button>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <div class="product-brand"><?= htmlspecialchars($item['brand']) ?></div>
                                    <div class="product-category"><?= htmlspecialchars($item['category']) ?></div>
                                    <div class="product-price">￥<?= formatPrice($item['price']) ?></div>
                                    <div class="product-colors">
                                        <?php foreach (array_slice($item['colors'], 0, 3) as $color): ?>
                                            <span class="color-dot" style="background-color: <?= $color ?>"></span>
                                        <?php endforeach; ?>
                                        <?php if (count($item['colors']) > 3): ?>
                                            <span class="color-count">+<?= count($item['colors']) - 3 ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- Sale Items Section -->
                <section class="product-section">
                    <div class="section-header">
                        <h2>タイムセール中のアイテム</h2>
                        <a href="#" class="view-all">すべて見る <i class="fas fa-chevron-right"></i></a>
                    </div>
                    <div class="product-grid">
                        <?php foreach ($sale_items as $item): ?>
                            <div class="product-card sale">
                                <div class="product-image">
                                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['brand']) ?>">
                                    <div class="sale-badge">SALE</div>
                                    <div class="product-overlay">
                                        <button class="quick-view-btn">クイックビュー</button>
                                        <button class="wishlist-btn"><i class="fas fa-heart"></i></button>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <div class="product-brand"><?= htmlspecialchars($item['brand']) ?></div>
                                    <div class="product-category"><?= htmlspecialchars($item['category']) ?></div>
                                    <div class="product-price">￥<?= formatPrice($item['price']) ?></div>
                                    <div class="product-colors">
                                        <?php foreach (array_slice($item['colors'], 0, 3) as $color): ?>
                                            <span class="color-dot" style="background-color: <?= $color ?>"></span>
                                        <?php endforeach; ?>
                                        <?php if (count($item['colors']) > 3): ?>
                                            <span class="color-count">+<?= count($item['colors']) - 3 ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- New Arrivals Section -->
                <section class="product-section">
                    <div class="section-header">
                        <h2>新着アイテム</h2>
                        <a href="#" class="view-all">すべて見る <i class="fas fa-chevron-right"></i></a>
                    </div>
                    <div class="product-grid">
                        <?php foreach ($new_arrivals as $item): ?>
                            <div class="product-card new">
                                <div class="product-image">
                                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['brand']) ?>">
                                    <div class="new-badge">NEW</div>
                                    <div class="product-overlay">
                                        <button class="quick-view-btn">クイックビュー</button>
                                        <button class="wishlist-btn"><i class="fas fa-heart"></i></button>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <div class="product-brand"><?= htmlspecialchars($item['brand']) ?></div>
                                    <div class="product-category"><?= htmlspecialchars($item['category']) ?></div>
                                    <div class="product-price">￥<?= formatPrice($item['price']) ?></div>
                                    <div class="product-colors">
                                        <?php foreach (array_slice($item['colors'], 0, 3) as $color): ?>
                                            <span class="color-dot" style="background-color: <?= $color ?>"></span>
                                        <?php endforeach; ?>
                                        <?php if (count($item['colors']) > 3): ?>
                                            <span class="color-count">+<?= count($item['colors']) - 3 ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>
        </div>
    </main>
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2025 ZOZOTOWN. All rights reserved.</p>
            <ul class="footer-links">
                <li><a href="#">プライバシーポリシー</a></li>
                <li><a href="#">利用規約</a></li>
                <li><a href="#">お問い合わせ</a></li>
            </ul>
        </div>
    </footer>
    <script src="script.js"></script>
</body>
</html>
