<?php

// サイコロ二つ振った出目によって料理と飲み物の量が変わる
$dice1 = random_int(1, 6);
$dice2 = random_int(1, 6);
$price = 420; //通常価格
$drink = '普通ジョッキ';

// TODO: サイコロの出目によって料金と飲み物の量を変わるif文
// How to define even number: Can be divided by 2 =0 ; if not=1


// サイコロの出目によって料金と飲み物の量を変わるif文
$sum = $dice1 + $dice2; // 合計を計算

if ($dice1 === 1 && $dice2 === 1) {
    $price = 0; // 無料
    $drink = 'メガジョッキ'; // メガジョッキ
} elseif ($dice1 === 1 || $dice2 === 1) {
    $price = 0; // 無料
    $drink = '普通ジョッキ'; // 飲み物はデフォルトのまま
} elseif ($sum % 2 === 0) { // 合計が偶数の場合
    $price = $price / 2; // 半額
    $drink = '普通ジョッキ'; // 飲み物はデフォルトのまま
} else { // 合計が奇数の場合
    $price = 420; // 通常価格
    $drink = 'メガジョッキ'; // メガジョッキ
}

echo "サイコロ1: {$dice1}<br>";
echo "サイコロ2: {$dice2}<br>";
echo "料金: {$price}円<br>";
echo "飲み物: {$drink}<br>";
