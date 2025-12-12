<?php

require_once __DIR__ . '/../functions/student.php';
require_once __DIR__ . '/../classes/Post.php';
require_once __DIR__ . '/../classes/PostDAO.php';

$student = auth();

if (is_null($student)) {
    header('Location: ../login.php');
    exit;
}

if (isset($_POST['submit-button'])) {
    $post = new Post();
    $post->title = $POST['title'];
    $post->body = $POST['body'];
    $post->author = $student['number'];

    $postDAO = new PostDAO();
    $postDAO->save($post);

    header('Location: ../index.php');
    exit;
}

?>
<html>

<body>
    <h1>新規投稿</h1>
    <form action="./create.php" method="post">
        <div>
            <label>
                タイトル<br>
                <input type="text" name="title">
            </label>
        </div>
        <div>
            <label>
                本文<br>
                <textarea name="body"></textarea>
            </label>
        </div>
        <div>
            <input type="submit" name="submit-button" value="投稿">
        </div>
    </form>
</body>

</html>
