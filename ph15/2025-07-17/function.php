<?php

// スピードと距離から移動時間を出す
// 10 キロを時速5キロで移動すると2時間かかる
// 関数の引数と返り値は型（Type）を指定しよう
// string: 文字列
// int (integer): 整数（小数点がない数字）
// float: 浮動小数点（少数がある数字）
// bool (boolean): 論理値（true / false）
// array: 配列、連想配列
// void: 返り値なし
function getTravelTime(float $distance, float $speed): int
{
    $time = $distance / $speed;

    // round: 小数点以下を四捨五入
    //ceil:切り上げ。向上取整到最近的整数.无论小数部分是多少，都会进位到下一个整数
    //floor:切り捨て。向下取整到最近的整数 .无论小数部分是多少，都会舍去小数部分
    return round($time);
}

$time1 = getTravelTime(10, 5);
echo "{$time1}時間";
echo '<br>';
$time2 = getTravelTime(15, 5);
echo "{$time2}時間";
echo '<br>';
$time3 = getTravelTime(10, 3);
$time3 *= 60;
echo "{$time3}分";
// 引数の型が違うのでエラーになる
//getTravelTime('a', 'b');
