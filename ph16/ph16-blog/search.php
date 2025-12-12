<?php

require_once __DIR__ . '/classes/PostDAO.php';

$blogs = [];

if (isset($_GET['submit-button'])) {
    $query = $_GET['query'];
    $blogDAO = new PostDAO();
    $blogs = $blogDAO->search($query);
}

require_once __DIR__ . '/includes/header.php'; // <--- 新增

?>
<html>

<body>
    <h1>フリーワード検索</h1>
    <form action="./search.php" method="GET">
        <div>
            検索ワード:
            <input type="text" name="query">
            <input type="submit" name="submit-button">
        </div>
    </form>
    <h2>検索結果</h2>
    <?php if (empty($blogs)): ?>
        <div>
            検索結果がありませんでした
        </div>
    <?php endif ?>
    <?php foreach ($blogs as $blog): ?>
        <div>
            <p><?= $blog->id ?></p>
            <p><?= $blog->title ?></p>
            <p><?= $blog->body ?></p>
        </div>
        <hr>
    <?php endforeach ?>
    <div>
        <a href="./index.php">投稿一覧へ戻る</a>
    </div>
</body>

</html>

<?php
// フッターをインクルード
require_once __DIR__ . '/includes/footer.php'; // <--- 新增
?>
