<?php

// 関数の作成
// calcTax 関数名
// $price 引数 argument
function calcTax($price, $taxRate = 10)
{
    // return はよびだし元に結果を返す
    return $price * (1 + $taxRate / 100);
}

