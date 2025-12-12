<?php

function getSizePrice(string $size): int
{
    $price = 0;

    if ($size === 'S'){
    // return が実行されてると
    //　以降の処理は実行されない
        return 1500;
    }
    if ($size === 'M'){
        return 2000;
    }
    if ($size === 'L') {
        return 2500;
    }

    return 0;
}

function getToppingPrices(array $toppings):int
{
    return 0;
}
