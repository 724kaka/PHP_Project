<?php


// 色んな配列を考える
// 好きな食べ物の配列を作って出力する
// 私が好きな食べ物は？個です
// 1番好きな食べ物は？です
// 2番目に好きな食べ物は？です
$favoriteFoods = ['お寿司','焼肉','つけ麵'];
echo '好きな食べ物は' . count($favoriteFoods) . '個です<br>';
for ($i = 0; $i < count($favoriteFoods); $i++) {
    echo $i + 1 . '番目に好きな食べ物は' . $favoriteFoods[$i] . 'です<br>';
}

//最近買ったモノの値段の配列を作る
//一番高いモノの値段を出す
//3000円以内のものは除外した新しい配列を作る
//この配列の平均額を出す
$shoppingHistories = [
    280, // 卵
    150, // えんぴつ
    360, // りんご
    480, // コーヒー
    25050, //掃除機ロボット
    25000,//コンセントチケット
];
$maxPrice = 0;
$shoppingHistories3000 = []; //3000円以内のものを入れる
for ($i = 0; $i < count($shoppingHistories); $i++) {
    if ($shoppingHistories[$i] > $maxPrice) {
        $maxPrice = $shoppingHistories[$i];
    }
    if ($shoppingHistories[$i] <= 3000 ) {
        $shoppingHistories3000[] = $shoppingHistories[$i];
    }
}
echo "最高金額:{$maxPrice}円<br>";
var_dump($shoppingHistories3000);
// 平均額を出す式:　平均額 = 合計金額 / 個数
$sum = 0;
for ($i = 0; $i < count($shoppingHistories3000); $i++) {
    $sum += $shoppingHistories3000[$i];
}
$average = $sum / count($shoppingHistories3000);
echo "平均額:{$average}円<br>";

echo '<hr>';
for ($i = 0; $i < 5; $i++) {
    echo "●";

// 5●　IN VERTICAL
//　●と○交互
// for ($i = 0; $i < $size; $i++) {
//     // 0 の場合は●
//     // 1 の場合は○
//     // 2 の場合は●
//     // if $i /2 = 0 is●
//     if ($i % 2 === 0) {
//     echo "●<br>";
//     } else {
//     echo "○<br>";
//     }
//三項演算子
//条件　？　TRUEの値　：　FALSEの値
    echo $i % 2 === 0 ? '●<br>' : "○<br>";
}
echo '<hr>';

// 5 x 5 の四角形
for ($i = 0; $i < 5; $i++) {
    for ($j = 0; $j < 5; $j++) {
        echo "●";
    }
    echo "<br>";
}
echo '<hr>';
/*
●○●○●
○●○●○
●○●○●
○●○●○
●○●○● */
for ($i = 0; $i < 5; $i++) {
    for ($j = 0; $j < 5; $j++) {
        if (($i + $j) % 2 == 0) {
            echo "●";
        } else {
            echo "○";
        }
    }
    echo "<br>";
}
echo '<hr>';

// for文を使って　6x4　の四角形を出力する
for ($i = 0; $i < 6; $i++) {
    for ($j = 0; $j < 4; $j++) {
        echo "●";
    }
    echo "<br>";
}
echo '<hr>';
//三角形
for ($i = 0; $i <= 3; $i++) {
    for ($j = 0; $j <= $i; $j++) {
        echo "●";
    }
    echo "<br>";
}
echo '<hr>';
//逆向きも作る
for ($i = 3; $i > 0; $i--) {
    for ($j = 0; $j < $i; $j++) {
        echo "●";
    }
    echo "<br>";
}
echo '<hr>';
/*
●○○○○
○●○○○
○○●○○
○○○●○
○○○○● */
for ($y = 0; $y < 5; $y++) {
    for ($x = 0; $x < 5; $x++){
        echo $y === $x ? '●' : '○';
    }
    echo '<br>';
}
echo '<hr>';

for ($y = 4; $y >=0; $y--) {
    for ($x = 0; $x < 5; $x++){
        echo $y === $x ? '●' : '○';
    }
    echo '<br>';
}
echo '<hr>';
