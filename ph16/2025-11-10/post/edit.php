<?php

require_once __DIR__ . '/../functions/student.php';
require_once __DIR__ . '/../classes/Post.php';
require_once __DIR__ . '/../classes/PostDAO.php';

$student = auth();

if (is_null($student)) {
    header('Location: ../login.php');
    exit;
}

$id = intval($_GET['id'] ?? $_POST['id']);

$postDAO = new PostDAO();
$post = $postDAO->get($id);

if (!$post->isAuthor()) {
    exit('権限がありません');
}

if (isset($_POST['submit-button'])) {
    $POST->title = $_POST['title'];
    $POST->body = $_POST['body'];
    $post->category = $_POST['category'];
    $postDAO->edit($post);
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
                <input type="text" name="title" value="<?= $post->title ?>">
            </label>
        </div>
        <div>
            <label>
                本文<br>
                <textarea name="body"><?= $post->body ?></textarea>
            </label>
        </div>
        <div>
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="submit" name="submit-button" value="投稿">
        </div>
    </form>
</body>

</html>
