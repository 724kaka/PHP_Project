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
    $post->title = $_POST['title'];
    $post->body = $_POST['body'];
    $post->author = $student['number'];
    $post->category = $_POST['category'];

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
                カテゴリー<br>
                <select name="cateory">
                    <option value="学園生活">学園生活</option>
                    <option value="就職情報">就職情報</option>
                    <option value="入学情報">入学情報</option>
                </select>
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
