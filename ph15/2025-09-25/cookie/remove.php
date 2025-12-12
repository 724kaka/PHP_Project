<?php

// クッキーの削除
//過去の有効期限にする
setcookie('sample', '', time() - 1, '/');

echo 'クッキー削除しました';
