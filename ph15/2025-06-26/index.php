<?php

$file = fopen('./interns.csv', 'r');


// 読み込んだデータを入れる配列
$inters = [];

// ヘッダーの行を読み込んで何もしない
// 1番上の行をスキップする
fgets($file);

while (!feof($file)) {
    $line = fgets($file);
    // 文字列を「,」で分割して配列にする
    $data = explode(',', $line);

    // 空行があったら繰り返しを終了
    if (empty($data[0])) {
        break;
    }

    $intern = [
        'title' => $data[0],
        'image' => $data[1],
        'companyName' => $data[2],
    ];

    $interns[] = $intern;
}

fclose($file);

?>
<html>
    <body>
        <h1>募集中のインターン一覧</h1>
        <?php foreach ($interns as $intern): ?>
            <div>
                <h2>
                    <?= $intern['title'] ?>
                </h2>
                <div>
                    <img src="<?= $intern['image'] ?>">
                </div>
            </div>
        <?php endforeach ?>
    </body>
</html>
