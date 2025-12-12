<?php

// クッキーの保存
//名前、値、有効期限（現在時刻から30秒後）、有効なディレクトリを設定
//TODO: 30日後に有効期限を変更 (second * minute * hour * day * month * year)
setcookie('sample', 'hogehoge', time() + 60 * 60 * 24 * 30, '/');

echo 'クッキー保存しました';
echo '<br>';
// 1970年1月1日(Unix Time)からの経過秒数を返す
echo time ();
