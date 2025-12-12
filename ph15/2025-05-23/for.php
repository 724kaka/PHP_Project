<?php

// $count = 1 初期値1の変数を作成
// $count <=　10 繰り返す条件
// ($count が 10以下の場合繰り返す)
// $count++ 繰り返しごとに $count を1ずつ増やす
for ($count = 1; $count <=10; $count++) {
    echo $count . '<br>';
}

echo '<hr>';

// TODO:　0から10まで2ずつカウントが増えるfor文
// 0, 2, 4, 6, 8, 10
for ($count = 0; $count <=10; $count += 2) {
    echo $count . '<br>';
}

// TODO: 5から‐5まで1ずつカウントが減るfor文
// 5, 4, 3, 2, 1, 0, -1, -2, -3, -4, -5
for ($count =5; $count <= -5; $count--) {
    echo $count . '<br>';
}

echo '<hr>';

// ちいかわカチャを10回引く
// TODO: 1回３００円て、掛かった金額を出す
$cost= 300;
// 掛かったお金
$totalCost = 0;
for ($count = 1; $count <= 10; $count++){
    $result = null;

    $randomNumber = random_int(1, 10);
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
    echo"$count 回目: $result<br>";

    // ハチワレが出たらお金を払わない
    if ($result === 'ハチワレ') {
        // 以降の処理を実行せずに、
        // 次の繰り返しに進む
        continue;
    }
    $totalCost += $cost;

    // ちいかわが出たら繰り返しを終了する
    if ($result === 'ちいかわ'){
        break;
        // 一番内側の繰り返しをぬける
    }
}
