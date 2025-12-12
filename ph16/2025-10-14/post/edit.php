<?php

require_once __DIR__ . '/../functions/post.php';
require_once __DIR__ . '/../functions/student.php';
require_once __DIR__ . '/../functions/author.php'; // Add this if isAuthor is defined here

$student = auth();

if (is_null($student)) {
    header('Location: ../login.php');
    die;
}

$id = $_GET['id'] ?? $_POST['id'] ?? null;

if (!isAutour($id, $student['number'])) {
    die('権限がありません');
}

$post = getPost($id);

if (isset($_POST['submit-button'])) {
        $title = $_POST['title'];
        $body = $_POST['body'];
        //TODO:編集の関数を作る
        //student.php の editStudent を参考にする
    editPost($id, $title, $body);
    header('Location: ../index.php');
    exit;
}

?>
<html>

<body>
    <h1>記事編集</h1>
    <form action="./edit.php" method="post">
        <div>
            <label>
                タイトル<br>
                <input
                type="text"
                name="title"
                value="<?= $post['title'] ?>">
            </label>
        </div>
        <div>
            <label>
                本文<br>
                <textarea name="body"><?= $post['body'] ?></textarea>
            </label>
        </div>
        <div>
            <input type="hidden" name="id" value="<?= $post['id'] ?>">
            <input type="submit" name="submit-button" value="編集">
        </div>
    </form>
</body>

</html>
