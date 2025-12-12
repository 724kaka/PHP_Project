<?php

// //　文字列は「'」「"」で囲うよ
// echo '<h1>GWに使ったお金</h1>';
// echo '04/29';
// // 数値はぞのまま書くよ;
// echo 1000 + 1000 + 1000;

$sum0429 = 7000;
$sum0501 = 10000 * 2;
$sum0503 = 4500;
$sum0504 = 4000 + 4000;
$totalCost = $sum0429 + $sum0501 + $sum0503 + $sum0504;
$average = 20000;
?>
<html>
    <body>
        <h1>GWに使ったお金</h1>
        <p>
            04/29 めし
            <?= $sum0429 ?>円
        </p>
        <p>
            05/01 のみかい
            <?= $sum0501 ?>円
        </p>
        <p>
            05/03 チケット
            <?= $sum0503 ?>円
        </p>
        <p>
            05/04 めし
            <?= $sum0504 ?>円
        </p>
        <p>
            総額
            <?= $totalCost ?>円
        </p>
        <?php if ($totalCost > $average): ?>
            <p>使いすぎました...</p>
        <?php else: ?>
            <p>節約できました</p>
        <?php endif ?>

            </p>
        </p>
    </body>
</html>
