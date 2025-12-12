<?php

require_once __DIR__ . '/../functions/post.php';
require_once __DIR__ . '/../functions/student.php';

$student = auth();

if (is_null($student)) {
    header('Location: ../index.php');
    die;
}

if (isset($_POST['submit-button'])) {
    $post = [
        'title' => $_POST['title'],
        'body' => $_POST['body'],
        'author' => $student['number'], // 投稿した人の学籍番号
    ];
    savePost($post);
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
