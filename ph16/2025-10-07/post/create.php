<?php

require_once __DIR__ . '/../functions/post.php';

if (isset($_POST['submit-button'])) {
    $post = [
        'title' => $_POST['title'],
        'body' => $_POST['body'],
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
