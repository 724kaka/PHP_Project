<?php

$seats = [
    '野原',
    '永島',
    '森田',
    '',
    'リプイカ',
    '高橋',
    '渡辺',
    'バドジャル',
];

echo $seats[2];
echo '<br>';
echo count($seats);
echo '<br>';

for ($i = 0; $i < count($seats); $i++) {
    echo $seats[$i];
    echo'<br>';

}

echo '<hr>';

//　多次元配列 2次元配列
$seats = [
    ['田中', '山田'],
    ['吉田', '山本'],
];

echo count($seats);// 2
echo '<br>';
echo count($seats[0]);// 2
echo $seats[0][0];
echo $seats[0][1];
echo $seats[1][0];
echo $seats[1][1];
