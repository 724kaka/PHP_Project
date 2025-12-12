<?php

require_once __DIR__ . '/../functions/post.php';
require_once __DIR__ . '/../functions/student.php';

$id = $_GET['id'];
$post = getPost($id);

// 投稿者を取得する
$author = getAuthor($id);

// ログインしている学生の情報を取得する
$student = auth();

// 表示された記事の投稿者かどうか
$isAuthor = false;

if (!is_null($student)) {
    $isAuthor = isAuthor($id, $student['number']);
}

?>
<html>

<body>
    <h1>
        <?= $post['title'] ?>
    </h1>
    <div>
        投稿者: <?= $author['number'] ?>
    </div>
    <div>
        <?= $post['body'] ?>
    </div>
    <?php if ($isAuthor): ?>
        <div>
            <a href="./edit.php?id=<?= $id ?>">編集</a>
            <a href="./delete.php?id=<?= $id ?>">削除</a>
        </div>
    <?php endif ?>
</body>

</html>
