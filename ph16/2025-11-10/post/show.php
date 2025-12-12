<?php

require_once __DIR__ . '/../functions/post.php';
require_once __DIR__ . '/../functions/student.php';
require_once __DIR__ . '/../classes/Post.php';
require_once __DIR__ . '/../classes/PostDAO.php';

$id = intval($_GET['id']);
$postDAO = new PostDAO();
$post = $postDAO->get($id);

?>
<html>

<body>
    <h1>
        <?= $post->title ?>
    </h1>
    <div>
        カテゴリー: <?= $post->category ?>
    </div>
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
