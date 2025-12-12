<?php

require_once __DIR__ . '/classes/Blog.php';

// mysqlに接続する
$pdo = new PDO(
    'mysql:charset=UTF8;dbname=ph16_blog;host=localhost',
    'root',
    'password'
);

// SQLを実行
$statement = $pdo->query('SELECT * FROM blogs');

$blogs = [];

// 結果が1行ずつ $row に連想配列として入る
foreach ($statement as $row) {
    // 結果を$blogsの配列に追加
    $blog = new Blog();
    // プロパティにDBのデータを入れる
    $blog->id = $row['id'];
    $blog->title = $row['title'];
    $blog->body = $row['body'];
    $blogs[] = $blog;
}

?>
<html>

<body>
    <h1>ブログ一覧</h1>
    <?php foreach ($blogs as $blog): ?>
        <div>
            <p><?= $blog->id ?></p>
            <p><?= $blog->title ?></p>
            <p><?= $blog->body ?></p>
        </div>
        <hr>
    <?php endforeach ?>
</body>

</html>
