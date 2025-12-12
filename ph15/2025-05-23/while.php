<?php

$result = null;
$count = 0;

// ちいかわがでるまで繰り返す
while ($result !== 'ちいかわ') {
    // $count を1個ずつ増やす(インクリメント)
    // $count = $count +1;
    // $count += 1;
    $count++;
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
    echo $result;
    echo '<br>';
}

echo "{$count}回目でちいかわが出ました";
