<?php
// セッションを開始
session_start();

// セッション変数を全て解除
$_SESSION = [];

// セッションクッキーを削除（もしあれば）
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// セッションを破壊
session_destroy();

// ログインページにリダイレクト
header('Location: ./login.php');
exit;
