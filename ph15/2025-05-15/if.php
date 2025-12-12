<?php

// 気温が２５以上は夏と出力する
// 30以上は真夏日と出力する
// 15以上は春と出力する
// それ以外は冬と出力する
$temperature = 16;

if ($temperature >= 30) {
    echo '真夏日';
} else if ($temperature >= 25) {
    echo '夏';
} else if ($temperature >= 15) {
    echo '春';
} else {
    echo '冬';
}

echo '<br>';

// TODO: 「今の気温OO度」と出力する
echo "今の気温{$temperature}度";
echo '<br>';

// 三項演算子
// 条件？TRUEの場合　：　FALSEの場合
echo $temperature >= 25 ? '夏' : '冬';

// difficult to see so do not do the following equation
//  echo $temperature >=25
    // ? $temperature >= 30 ?'真夏日':'夏'
    // :'冬';
