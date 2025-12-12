<?php

// 配送日
$shippingDay = 3;
// 配送料
$shippingFee = 1000;
// 配送する
$prefecture = '北海道';
// 商品の合計金額
$totalPrice = 7000;
// 商品の合計重量
$totalWeight = 3.5;

// TODO:配送日、配送料を決める if 文を書く
//北海道もしくは沖縄県の場合、配送日を5日に変更
if ($prefecture === '北海道' || $prefecture === '沖縄県') {
    $shippingDay = 5;
}
// 合計金額が５０００円以上かつ、重さが５KG未満の場合は配送料無料
    if ($totalPrice >= 5000 && $totalWeight < 5) {
    $shippingFee = 0;
}
// TODO: 05/05 になっちゃうのを5/5と表示する
$shippingDay = date('n月j日', strtotime("+{$shippingDay}Day"));
echo "配送日: {$shippingDay}日後<br>";
echo "配送料: {$shippingFee}円<br>";
echo "配送先: {$prefecture}<br>";
echo "合計金額: {$totalPrice}円<br>";
echo "重量: {$totalWeight}kg<br>";

// http://localhost/ph15/2025-05-22/if.php
