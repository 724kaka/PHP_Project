<?php

// 課題の点数が７０以上の場合は合格
// それ以外は不合格
$kadai1 = 0;

if ($kadai1 >= 70) {
    echo '合格';
} else {
    echo "課題１：不合格";
}
echo '<br>';

// 出席率が８０％未満の場合は科目留年
// それ以外は進級表示したい
$attendance = random_int(0, 100);

if ($attendance < 80) {
    echo '科目留年';
} else {
    echo "進級";
}
echo '<br>';

echo "課題: {$kaidai1}点 出席率: $attendance}%";


