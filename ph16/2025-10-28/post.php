<?php

require_once __DIR__ . '/classes/PostDAO.php';

$id = 1;

$postDAO = new PostDAO();
// DAO経由で投稿を取得
$post = $postDAO->getPost($id);

//フォームが送信された場合
if (isset($_POST)) {
    // フォームから送信されたデータで投稿を更新
    $post = new Post();
    $post->title = $_POST['title'];
    $post->body = $_POST['body'];
    $postDao->save($post);

    // DAO経由で投稿を保存
    $postDAO->save($post);
}

?>
<html>

<body>
    <h1><?= $post->title ?></h1>
    <div><?= $post->body ?></div>

