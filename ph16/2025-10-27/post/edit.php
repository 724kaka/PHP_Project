<?php

require_once __DIR__ . '/../functions/post.php';
require_once __DIR__ . '/../functions/student.php';

$student = auth();

if (is_null($student)) {
    header('Location: ../login.php');
    exit;
}

$id = $_GET['id'] ?? $_POST['id'] ?? null;

if (is_null($id)) {
    header('Location: ../index.php');
    exit;
}

if (!isAuthor($id, $student['number'])) {
    exit('権限がありません');
}

$post = getPost($id);

if (isset($_POST['submit-button'])) {
    $title = $_POST['title'];
    $body = $_POST['body'];
    editPost($id, $title, $body);
    header('Location: ../index.php');
    exit;
}

?>
<html>

<body>
    <h1>投稿編集</h1>
    <form action="./edit.php" method="post">
        <div>
            <label>
                タイトル<br>
                <input type="text" name="title" value="<?= $post['title'] ?>">
            </label>
        </div>
        <div>
            <label>
                本文<br>
                <textarea name="body"><?= $post['body'] ?></textarea>
            </label>
        </div>
        <div>
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="submit" name="submit-button" value="投稿">
        </div>
    </form>
</body>

</html>
