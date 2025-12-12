<?php

// 論理 算因子
// 課題１と課題２の点数をランダムに生成
$kadai1 = random_int(0, 100);
$kadai2 = random_int(0, 100);
echo "課題１: {$kadai1}点 課題２:{$kadai2}点<br>";


// kadai1とkadai2どちらも「７０」以上の場合は「合格」、
// AND条件　（どちらもという意味）　＆＆
if ($kadai1 >= 70 && $kadai2 >=70) {
    echo '合格';
}


// どちらかの課題が「７０」未満の場合は「科目留年」
// OR条件 (どちらかという意味)
if ($kadai1 < 70 && $kadai2 < 70) {
    echo '科目留年';
}


echo '<br>';
$age = random_int(0, 100);
echo "年齢: {$age}歳<br>";
// 小学生判定プログラム
// 年齢が７～１２歳の場合は「小学生」と表示

if ($age >= 7 && $age =<12) {
    echo '小学生';
}
