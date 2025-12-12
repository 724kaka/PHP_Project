<?php

require_once __DIR__ . '/classes/Blog.php';

// mysqlに接続する
$pdo = new PDO(
    'mysql:charset=UTF8;dbname=ph16_blog;host=localhost',
    'root',
    'password'
);

// blog.php?id=1
$id = $_GET['id'] ;

$statement = $pdo->prepare(query: 'SELECT*FROM blogs WHERE id = :id');
$statement->execute(params:[
    ':id' => $id
]);

$row = $statement->fetch();

$blog = new Blog();
$blog->id = $row['id'];
$blog->title = $row['title'];
$blog->body = $row['body'];

?>
<html>

    <body>
        <h1>ブログ</h1>
            <p><?= $blog->id ?></p>
            <h1><?= $blog->title ?></h1>
            <p><?= $blog->body ?></p>
    </body>

