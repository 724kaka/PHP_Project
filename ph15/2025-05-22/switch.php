<?php

echo '１つ目の数字を入力してね: ';
$num1 = intval(trim(fgets(STDIN)));

echo '２つ目の数字を入力してね: ';
$num2 = intval(trim(fgets(STDIN)));

echo '計算方法を選んでね (+, -, *, /): ';
$operator = trim(fgets(STDIN));

$result = 0;

// 計算処理
switch($operator) {
        case '+':
            $result = $num1 + $num2;
            break;
        case '-':
            $result = $num1 - $num2;
            break;
        case '*';
         $result = $num1 * $num2;
            break;
        case '/':
            if ($num2 === 0) {
            echo '0で割ることはできません';
            return;
            }
            $result = $num1 / $num2;
            break;
        default:
        echo 'その計算はできません';
        return;
}
echo "{$num1} {$operator} {$num2} = {$result}";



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


echo "{$num1} {$operator} {$num2} = {$result}";

?>

