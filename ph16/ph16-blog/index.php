<?php

require_once __DIR__ . '/classes/Auth.php';
require_once __DIR__ . '/classes/PostDAO.php';

$auth = new Auth();
$student = $auth->getLoggedInStudent();

$postDAO = new PostDAO();
$posts = $postDAO->getAll();

// ヘッダーをインクルード
require_once __DIR__ . '/includes/header.php';

?>
<html>

<body>
    <h1>ハルブロ</h1>
    <h2>記事一覧</h2>
    <?php foreach ($posts as $post): ?>
        <div>
            <a href="./post/show.php?id=<?= $post->id ?>">
                <?= $post->title ?>
                (<?= $post->category ?? '未分類' ?> | <?= $post->createdAt ?? '日付なし' ?>)
            </a>
<?php
        // 判斷是否顯示編輯/刪除按鈕 (這裡假設 $student 已經被定義且是當前登入者)

        // 條件檢查：
        // 1. 使用者必須處於登入狀態 (!is_null($student))
        // 2. 文章必須有作者資訊 ($post->studentNumber)
        // 3. 當前登入者的學號 必須與 文章作者的學號 相符 ($student->number === $post->studentNumber)

        if (!is_null($student) && isset($post->studentNumber) && $student->number === $post->studentNumber):
        ?>
            [ <a href="./post/edit.php?id=<?= $post->id ?>">編集</a> ]
            [ <a href="./post/delete.php?id=<?= $post->id ?>" onclick="return confirm('本当に削除しますか？')">削除</a> ]
        <?php endif; ?>
        
        </div>
        <hr>
    <?php endforeach ?>
    <div>
        <a href="./post/create.php">
            新規投稿
        </a>
    </div>

<?php
// フッターをインクルード
require_once __DIR__ . '/includes/footer.php'; // <--- 新增
?>

</body>

</html>
