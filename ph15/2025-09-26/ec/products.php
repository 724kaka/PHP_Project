<?php

// ECサイトの商品ページ
$cart = [
    'りんご' => 3,
    'みかん' => 5,
];

// カート情報をcookieに保存する
$jsonString = json_encode($cart);
setcookie('cart', $jsonString, time() + 60 * 60, '/');

echo 'カート情報を保存しました';

var_dump($jsonString);
