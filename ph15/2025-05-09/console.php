<?php

echo '年齢を入力してね:';
// コンソールから入力をうけと
$age = fgets(STDIN);

if ($age < 18) {
    echo '18歳未満の方は利用できません。';
    // プログラムをここで終了する
    return;
}

echo '１つ目の数字を入力してね: ';
$num1 = intval(trim(fgets(STDIN)));

echo '２つ目の数字を入力してね: ';
$num2 = intval(trim(fgets(STDIN)));

echo '３つ目の数字を入力してね: ';
$num3 = intval(trim(fgets(STDIN)));

echo '計算方法を選んでね (+, -, *, /): ';
$operator = trim(fgets(STDIN));

$result = 0;

// 計算処理
if ($operator === '+') {
    $result = $num1 + $num2;
} else if ($operator === '-') {
    $result = $num1 - $num2;
} else if ($operator === '*') {
    $result = $num1 * $num2;
} else if ($operator === '/') {
    if ($num2 === 0) {
        echo '0で割ることはできません';
        // programme finished here.
        // start / from here.
        return;
    }
    $result = $num1 / $num2 ;
} else {
    echo 'その計算はできません';
    return;
}
    echo "無効な演算子が入力されました。";
    exit;


echo "{$num1} {$operator} {$num2} {$operator} {$num3} = {$result}";

?>
