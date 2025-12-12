<?php
// header.php

// 1. セッションがまだ開始されていない場合は開始する
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Authクラスの読み込み
// 親ディレクトリの classes/Auth.php を読み込む (パスが重要)
if (!class_exists('Auth')) {
    require_once __DIR__ . '/../classes/Auth.php';
}

// 3. $student 変数を定義し、ログイン状態を取得する
// どのページから読み込まれても、この変数が常に利用可能であることを保証する
$auth = new Auth();
$student = $auth->getLoggedInStudent();
// 現在のページのパスを取得
$current_page = basename($_SERVER['PHP_SELF']);
$current_path = $_SERVER['PHP_SELF'];
$is_in_post_folder = strpos($current_path, '/post/') !== false;
$base_path = $is_in_post_folder ? '../' : './';

?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <title>ハルブロ | <?= $current_page ?></title>
    <style>
        body {
            font-family: 'Yu Gothic', 'Meiryo', sans-serif; margin: 0; background-color: #f4f4f4; }
        .container {
            max-width: 800px;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #ddd;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .nav-links a {
            margin-left: 15px;
            text-decoration: none;
            color: #007bff;
        }
        .error {
            color: red;
            font-weight: bold;
        }
        h1 {
            margin: 0;
            color: #333;
        }
        hr {
            border: 0;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header-nav">
        <h1>ハルブロ</h1>
        <div class="nav-links">
            <a href="<?= $base_path ?>index.php">投稿一覧</a>
            <a href="<?= $base_path ?>search.php">検索</a>
            <a href="<?= $base_path ?>contact.php">お問い合わせ</a>

            <?php if (is_null($student)): ?>
                <a href="<?= $base_path ?>login.php">ログイン</a>
            <?php else: ?>
                <a href="<?= $base_path ?>my-page.php">マイページ</a>
            <?php endif ?>
        </div>
    </div>
