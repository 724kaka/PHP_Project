<?php

require_once './functions/student.php';
require_once './functions/post.php';

$student = auth();

if (is_null($student)) {
    header('Location: ./login.php');
    die;
}

$posts = getPostsByAuthor($student['number']);

?>
<html>

<body>
    <h1>マイページ</h1>
    <div>
        学籍番号:<?= $student['number'] ?>
    </div>
    <div>
        学年:<?= $student['year'] ?>年生
    </div>
    <div>
        学費:<?= $student['tuitionFee'] ?>円
    </div>
    <div>
        <a href="./edit.php">変更</a>
    </div>
    <div>
        <a href="./logout.php">ログアウト</a>
    </div>
    <div>
        <a href="./index.php">投稿一覧</a>
    </div>
    <div>
        <h3>自分の投稿</h3>
        <?php foreach ($posts as $post): ?>
            <div>
                <a href="./post/show.php?id=<?= $post['id'] ?>">
                    <?= $post['title'] ?>
                </a>
                 <a href="./post/edit.php?id=<?= $post['id'] ?>">
                    編集
                </a>
                <a href="./post/delete.php?id=<?= $post['id'] ?>">
                    削除
                </a>
            </div>
        <?php endforeach ?>
    </div>
</body>

</html>
