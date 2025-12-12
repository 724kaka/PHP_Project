<?php

session_start();

// セッションの削除
// studentNumber が key のセッションを削除
// unset($_SESSION['studentNumber']);

// すべてのセッションを削除
$_SESSION = [];
session_destroy();

// セッションを削除
setcookie('studentNumber', '', time() - 1, '/');

header('Location: ./login.php');
exit;
