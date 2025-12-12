<?php

session_start();

// セッションのユーザー情報を削除
unset($_SESSION['studentNumber']);

// 永続ログイン用のCookie（loginToken）を削除
// Cookieを削除するには、有効期限を過去にする
setcookie('loginToken', '', time() - 3600, '/');

// 古いCookie（studentNumber）も念のため削除
setcookie('studentNumber', '', time() - 3600, '/');

header('Location: ./login.php');
exit;
