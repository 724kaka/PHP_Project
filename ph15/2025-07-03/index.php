<?php

// open file in reading mode ファイルを読み込み（read）モードで開く
$file = fopen('./count.txt', 'r');

//make the number in the file into integer ファイルを1行読み込んで整数型（integer）に変換
$count = intval(fgets($file));

// $count = $count + 1
$count++;

fclose($file);

// ファイルを書き込み（write）モードで開く
$file = fopen('./count.txt', 'w');
fwrite($file, $count);
fclose($file);

echo "閲覧回数{$count}";

// 追記（append）モードでログファイルを開く
$logFile = fopen('./accessLog.log', 'a');

$dateTime = date('Y-m-d H:i:s');
$url = $_SERVER['REQUEST_URI'];

// \n は改行コード
// 特別な文字なので「"」の中で書く
fwrite($logFile, "{$dateTime} - {$url}\n");

fclose($logFile);
