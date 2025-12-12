<?php

$text = 'a,b,c';
// 文字列を「,」で区切って配列にする
$array = explode(',', $text);
echo $array[0];
echo '<br>';
echo $array[1];
echo '<hr>';

// read モードでファイルを開く
$file = fopen('./students.csv', 'r');

// feof (End Of file)
// ファイルの最後の行になったら true を返す
while (!feof($file)) {
    // ファイルから一行ずつ読み込んむ
    $line = fgets($file);
    // delete the situation with BOM
    $line = preg_replace('/^\xEF\xBB\xBF/', '', $line);
    $studentData = explode(',', $line);

    if (empty($studentData[0])) {
        break;
    };

    echo "名前:{$studentData[0]}<br>";
    echo "学部:{$studentData[1]}";
    echo '<hr>';
};

// ファイルを閉じる
fclose($file);
