<?php

require_once __DIR__ . '/../functions/post.php';
require_once __DIR__ . '/../functions/student.php';
require_once __DIR__ . '/../classes/Post.php';

$id = $_GET['id'];
// 後でCSVからデータ読み込む
// インスタンス化（クラスを使えるようにする）
$post = new Post();
// プロパティに値を入れる
$post->id = intval($id);
$post->title = 'サンプルタイトル';
$post->body = 'サンプル本文';
$post->author = 'THS11041';

?>
<html>

<body>
    <h1>
        <?= $post->title ?>
    </h1>
    <div>
        投稿者: <?= $post->author ?>
    </div>
    <div>
        <?= $post->body ?>
    </div>
    <?php if ($post->isAuthor()): ?>
        <div>
            <a href="./edit.php?id=<?= $id ?>">編集</a>
            <a href="./delete.php?id=<?= $id ?>">削除</a>
        </div>
    <?php endif ?>
</body>

</html>
