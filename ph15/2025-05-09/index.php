<?php

// 姓と名の変数をつくる
$lastName = 'LI';
$firstName = ' PUI KA';

echo $lastName;
echo $firstName;

echo '<br>';

//　変数を結合してフルネームを作る
// 「．」は文字列の結合
$fullName = $lastName . $firstName;

echo $fullName;

echo '<br>';

// 生まれたとし
$birthYear = 2008;
// ことし
$year = date('Y');
echo $year;
// echo $year;
// 今の年齢
$age = $year - $birthYear;

// 変数展開
// 　「"」で文字を囲んで｛｝で変数を囲む
echo "今年{$age}歳です";

echo '<br>';
$a = 10;
$b = 10;
echo $a . $b; // 1010
// echo $a + $b; //20
echo '<br>';
$c = 'ccc';
$d = 'ddd';
$d .= $c;
// $d = $d . $c; って書くのと一緒
echo $d; // dddcc
echo '<br>';

// > $age が　20　より大きい
// >= $age が　20　以上
if ($age >= 20) {
    echo 'お酒飲めます';
} else {
    // if 文に入らなかった場合
    // else 文に入る
    echo 'お酒飲めません';

echo '<br>';

    // if 文のネスト（入れ子）
    if ($age >= 18) {
        echo '成人はしてます';
    } else {
        echo '成人はしてません';
    }
}
// TODO: 20歳未満はお酒飲めませんと出力
