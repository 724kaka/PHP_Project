<?php

$age = random_int(0, 100);
$price = 0;

// TODO: 年齢によって料金を決めるif文を書く

if ($age > 20) {
    $price = 2000;    // 一般価格
} elseif ($age > 18) {
    $price = 1500;  // 大学生料金
} elseif ($age < 18) {
    $price = 1000; // 高校生,中 / 小学生,幼児（3才～）
}

// TODO:全員料金を更に10%オフにする
$price = $price * 0.9;


echo "年齢: {$age}歳<br>";
echo "料金: {$price}円<br>";



