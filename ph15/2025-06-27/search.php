<?php
// Read items from CSV
$items_file = fopen('./items.csv', 'r');
if (!$items_file) {
    die('items.csv を開けませんでした。');
}

$items = [];
$items_header = fgetcsv($items_file, 0, ',', '\\', '"');
$id_col = array_search('id', $items_header);
$brand_col = array_search('brand', $items_header);
$category_id_col = array_search('category_id', $items_header);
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
        'category_id' => $data[$category_id_col],
        'price' => $data[$price_col],
        'image' => $data[$image_col],
        'colors' => explode('|', $data[$colors_col]),
        'sizes' => explode('|', $data[$sizes_col])
    ];
    $items[] = $item;
}
fclose($items_file);

// Category mapping
$category_map = [
    101 => 'Tシャツ/カットソー',
    102 => 'シャツ/ブラウス',
    201 => 'デニムパンツ',
    202 => 'その他パンツ',
    301 => 'ジャケット/アウター'
];

// Get search parameters
$search_query = $_GET['q'] ?? '';
$category_filter = $_GET['category'] ?? '';
$price_min = $_GET['price_min'] ?? '';
$price_max = $_GET['price_max'] ?? '';
$sort_by = $_GET['sort'] ?? '';

// Filter items based on search criteria
$filtered_items = $items;

if (!empty($search_query)) {
    $filtered_items = array_filter($filtered_items, function($item) use ($search_query) {
        return stripos($item['brand'], $search_query) !== false ||
               stripos($category_map[$item['category_id']] ?? '', $search_query) !== false;
    });
}

if (!empty($category_filter)) {
    $filtered_items = array_filter($filtered_items, function($item) use ($category_filter, $category_map) {
        return $category_map[$item['category_id']] === $category_filter;
    });
}

if (!empty($price_min)) {
    $filtered_items = array_filter($filtered_items, function($item) use ($price_min) {
        return $item['price'] >= $price_min;
    });
}

if (!empty($price_max)) {
    $filtered_items = array_filter($filtered_items, function($item) use ($price_max) {
        return $item['price'] <= $price_max;
    });
}

// Sort items
if ($sort_by === 'price_low') {
    usort($filtered_items, function($a, $b) {
        return $a['price'] - $b['price'];
    });
} elseif ($sort_by === 'price_high') {
    usort($filtered_items, function($a, $b) {
        return $b['price'] - $a['price'];
    });
} elseif ($sort_by === 'brand') {
    usort($filtered_items, function($a, $b) {
        return strcmp($a['brand'], $b['brand']);
    });
}

function formatPrice($price) {
    return number_format($price);
}
?>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>検索結果 - ZOZOTOWN</title>
</head>
<body>
    <!-- Top Bar Section -->
    <header class="top-bar">
        <div class="top-bar-left">
            <div class="logo">ZOZOTOWN</div>
            <form class="search-bar" method="GET" action="search.php">
                <i class="fas fa-search"></i>
                <input type="text" name="q" placeholder="すべてのアイテムから探す" value="<?= htmlspecialchars($search_query) ?>">
            </form>
        </div>
        <div class="top-bar-right">
            <a href="index.php" class="icon-link"><i class="fas fa-home"></i> ホーム</a>
            <a href="#" class="icon-link"><i class="fas fa-user"></i> ログイン</a>
            <a href="#" class="icon-link"><i class="fas fa-heart"></i></a>
            <a href="#" class="icon-link"><i class="fas fa-shopping-cart"></i></a>
        </div>
    </header>

    <main>
        <div class="search-container">
            <!-- Search Filters -->
            <aside class="search-filters">
                <h3>フィルター</h3>
                <form method="GET" action="search.php">
                    <?php if (!empty($search_query)): ?>
                        <input type="hidden" name="q" value="<?= htmlspecialchars($search_query) ?>">
                    <?php endif; ?>
                    
                    <div class="filter-section">
                        <h4>カテゴリー</h4>
                        <?php foreach (array_unique($category_map) as $category): ?>
                            <label class="filter-option">
                                <input type="radio" name="category" value="<?= htmlspecialchars($category) ?>" 
                                       <?= $category_filter === $category ? 'checked' : '' ?>>
                                <?= htmlspecialchars($category) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="filter-section">
                        <h4>価格範囲</h4>
                        <div class="price-inputs">
                            <input type="number" name="price_min" placeholder="最小価格" value="<?= htmlspecialchars($price_min) ?>">
                            <span>〜</span>
                            <input type="number" name="price_max" placeholder="最大価格" value="<?= htmlspecialchars($price_max) ?>">
                        </div>
                    </div>

                    <div class="filter-section">
                        <h4>並び順</h4>
                        <select name="sort">
                            <option value="">おすすめ順</option>
                            <option value="price_low" <?= $sort_by === 'price_low' ? 'selected' : '' ?>>価格が安い順</option>
                            <option value="price_high" <?= $sort_by === 'price_high' ? 'selected' : '' ?>>価格が高い順</option>
                            <option value="brand" <?= $sort_by === 'brand' ? 'selected' : '' ?>>ブランド名順</option>
                        </select>
                    </div>

                    <button type="submit" class="apply-filters">フィルターを適用</button>
                    <a href="search.php<?= !empty($search_query) ? '?q=' . urlencode($search_query) : '' ?>" class="clear-filters">フィルターをクリア</a>
                </form>
            </aside>

            <!-- Search Results -->
            <div class="search-results">
                <div class="results-header">
                    <h2>
                        <?php if (!empty($search_query)): ?>
                            "<?= htmlspecialchars($search_query) ?>" の検索結果
                        <?php else: ?>
                            すべてのアイテム
                        <?php endif; ?>
                        <span class="results-count">(<?= count($filtered_items) ?>件)</span>
                    </h2>
                </div>

                <?php if (empty($filtered_items)): ?>
                    <div class="no-results">
                        <i class="fas fa-search"></i>
                        <p>検索条件に一致するアイテムが見つかりませんでした。</p>
                        <a href="index.php" class="back-to-home">ホームに戻る</a>
                    </div>
                <?php else: ?>
                    <div class="product-grid">
                        <?php foreach ($filtered_items as $item): ?>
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
                                    <div class="product-category"><?= htmlspecialchars($category_map[$item['category_id']] ?? 'その他') ?></div>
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
                <?php endif; ?>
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
