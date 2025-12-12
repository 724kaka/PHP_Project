<?php

require_once 'order-functions.php';

// ?? は左側の変数がない場合、右の変数が初期値として使われる
// ↓ と同じ意味になる
// $size = isset($_POST['size']) ? $_POST['size'] : 'M'
$size = $_POST['size'] ?? 'M';
$toppings = $_POST['toppings'] ?? [];
$prefecture = $_POST['prefecture'] ?? '東京都';

$sizePrice = getSizePrice($size);
?>
<html>

<body>
    <h1>注文金額</h1>
    <div>サイズ: <?= $size ?> 1500円</div>
    <div>
        トッピング
        <ul>
            <?php foreach ($toppings as $topping): ?>
            <li><?= $topping ?></li>
            <?php endforeach ?>
        </ul>
        500円
    </div>
    <div>
        お届け先:<?= $prefecture ?><br>
        送料:500円
    </div>
    <div>
        合計:2000円
    </div>
</body>

</html>
