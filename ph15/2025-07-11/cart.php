<?php

require_once './function.php';
$product1 = calcTax(100);//tax rate 10%
$product2 = calcTax(3000, 8);// tax rate 8%
$total = number_format($product1 + $product2);
$orderId = random_int(1000, 9999);

?>
<html>

<body>
    <h1>カートの中身</h1>
    <p>注文ID: <?= $orderId ?></p>
    <p>注文1: <?= $orderId ?>円</p>
    <p>注文2: <?= $orderId ?>円</p>
    <p>合計金額: <?= $total ?>円</p>
</body>
</html>
