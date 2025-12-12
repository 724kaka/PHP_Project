<?php

require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Post.php';
require_once __DIR__ . '/../classes/PostDAO.php';

$auth = new Auth();
$student = $auth->getLoggedInStudent();

if (is_null($student)) {
    header('Location: ../login.php');
    exit;
}

if (isset($_POST['submit-button'])) {
    $post = new Post();
    $post->title = $_POST['title'];
    $post->body = $_POST['body'];
    $post->category = $_POST['category'] ?? 'その他';

    $postDAO = new PostDAO();
    $postDAO->save($post, $student->number);

    header('Location: ../index.php');
    exit;
}
require_once __DIR__ . '/../includes/header.php';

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
            <label>
                カテゴリ<br>
                <select name="category">
                    <option value="技術">技術</option>
                    <option value="雑記">雑記</option>
                    <option value="ニュース">ニュース</option>
                    <option value="その他">その他</option>
                </select>
            </label>
        </div>
        <div>
            <input type="submit" name="submit-button" value="投稿">
        </div>
    </form>
</body>

</html>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
