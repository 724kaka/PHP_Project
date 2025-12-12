<?php

ini_set('date.timezone', 'Asia/Shanghai');

echo date('Y-m-d H:i:s');

// エラーを非表示にする
// 0 エラーを表示しない、 １ エラーを表示する
ini_set('display_errors', 0);

echo '<br>';
echo 10 / 5;
echo '<br>';
echo 10 / 0;
