<?php

// セッションの削除
// studentNumber が key のセッションを削除
unset($_SESSION['studentNumber']);

// すべてのセッションを削除
$_SESSION = [];
session_destroy();

header('Location: ./login.php');
exit;
