<?php

$randomNumber = random_int(1, 10);

// 変数の中身を確認するやつ
// int 整数型
var_dump($randomNumber);

// TODO:　数字の値によって
// 出てくるキャラクターを変える
// switch　文を書く
// 1:　ちいかわ
// 2 OR 3: ハチワレ
// 4 OR 5 OR 6: うさぎ
// その他: 鎧さん

// 結果を入れる変数 (初期値:null)
// null: 何もない状態
$RESULT = null;

switch ($randomNumber) {
    case 1:
        $result = 'ちいかわ';
        break;
    case 2:
    case 3:
        $result = 'ハチワレ';
        break;
    case 4:
    case 5:
    case 6:
        $result = 'うさぎ';
        break;
    default:
        $result = '鎧さん';
        break;
}

echo $result;

