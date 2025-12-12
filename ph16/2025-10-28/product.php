<?php

require_once __DIR__ . '/classes/Product.php';
require_once __DIR__ . '/classes/Category.php';

// 洋服のECサイト
// URLのGETパラメーターから商品IDを取得
$id = intval($_GET['id'] ?? 0);

if ($id === 1) {
    $product = new Product();
    $product->id = 1;
    $product->name = 'Tシャツ';
    $product->price = 3000;
    $product->size = 'M';
    $product->stock = 10;

    $category = new Category();
    $category->id = 1;
    $category->name = 'アウター';
    $category->slug = 'outer';
    $product->category = $category;

} else if ($id === 2) {
    $product = new Product();
    $product->id = 2;
    $product->name = 'ズボン';
    $product->price = 5000;
    $product->size = 'L';
    $product->stock = 0;

    $category = new Category();
    $category->id = 2;
    $category->name = 'パンツ';
    $category->slug = 'pants';
    $product->category = $category;
}

?>
<html>

<body>
    <h1><?= $product->name ?> の商品ページ</h1>
    <h2>カテゴリ: <?= $product->category->name ?></h2>
    <div><?= $product->price ?>円</div>
    <div>サイズ: <?= $product->size ?></div>
    <div><?= $product->getStockText() ?></div>
    <div>配送料: <?= $product->getShippingFee() ?>円</div>
</body>

</html>
