<?php

require_once __DIR__ . '/functions/post.php';
require_once __DIR__ . '/functions/student.php';

$student = auth();

$posts = getPosts();

?>
<html>

<body>
    <h1>ハルブロ</h1>
    <h2>記事一覧</h2>
    <?php foreach ($posts as $post): ?>
        <div>
            <a href="./post/show.php?id=<?= $post['id'] ?>">
                <?= $post['title'] ?>
            </a>
        </div>
        <hr>
    <?php endforeach ?>
    <div>
        <a href="./post/create.php">
            新規投稿
        </a>
    </div>
    <div>
        <?php if (is_null($student)): ?>
            <a href="./login.php">ログイン</a>
        <?php else: ?>
            <a href="./my-page.php">マイページ</a>
        <?php endif ?>
    </div>
</body>

</html>
