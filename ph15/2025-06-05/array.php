<?php

// 0~4までの数字を出力する for 文
for ($i = 0; $i <= 5; $i++) {
    echo $i . '<br>';
}

echo '<hr>';

// show all the name of the students
$students = [
    '小泉',
    '松本',
    '内田',
];

// 配列(array)の要素(element)を出力
// 配列の何番目かを指定
// 0, 1, 2 : add index=i ,key
echo $students[0];// 0番目の要素を指定
echo '<br>';
echo $students[1];// 1番目の要素を指定
echo '<br>';
echo $students[2];// 2番目の要素を指定
echo '<br>';
echo $students[3];// warning appeared
echo '<br>';
echo '配列の長さ:';
// 要素数は３だけど、indexは２まで
echo count ($students);
echo '<hr>';

// 配列の要素を全部出す
// count($students) >>> 3を返す
// i は　0, 1, 2 のとき繰り返す
for ($i = 0; $i <= count ($students); $i++) {
    // 配列(array)の要素(element)を出力
    echo $i . '<br>';
}

// 画面に収(おさ)まる要素数であれば一行で書けるよ
// 画面の変数名は複数形にするのが一般的
// e.g. $products, $users etc.
// 複数形にできない場合は　ＯＯLIST　とかにする
// $dataList など
$teachers = ['小泉先生', '松本先生', '内田先生'];

// こう書くのと一緒
// $teachers = [
    //'小泉先生',
    //'松本先生',
    //'内田先生',
// ];

// 古い書き方
// $teachers = array('小泉先生', '松本先生', '内田先生');

// 配列の最後に要素を追加
$teachers[] = '中川先生';
var_dump($teachers); // 配列の中身を確認

// TODO: $teachers の要素を出力するfor文
for ($i = 0; $i < count ($teachers); $i++) {
    echo $teachers[$i] . '<br>';
}
echo '<hr>';

// TODO:$teachers の内田先生から出力するfor文
for ($i = count($teachers) - 1; $i >= 0; $i--) {
    echo $teachers[$i] . '<br>';
}


$food = ['apple', 'orange', 'lemon'];
