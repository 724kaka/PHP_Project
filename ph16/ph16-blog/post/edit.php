<?php

require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Post.php';
require_once __DIR__ . '/../classes/PostDAO.php';

// 檢查使用者是否登入
$auth = new Auth();
$student = $auth->getLoggedInStudent();

if (is_null($student)) {
    header('Location: ../login.php');
    exit;
}

$id = intval($_GET['id'] ?? 0);
$postDAO = new PostDAO();
$post = $postDAO->get($id);


if (is_null($post) || $post->studentNumber !== $student->number) {
    header('Location: ../index.php');
    exit;
}


if (isset($_POST['submit-button'])) {
    $post->title = $_POST['title'];
    $post->body = $_POST['body'];
    $post->category = $_POST['category'] ?? $post->category;

    // PostDAO に更新メソッドを追加する必要があります (Step 4 で修正)
    $postDAO->update($post);

    header('Location: show.php?id=' . $post->id);
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>
    <h1>記事の編集</h1>
    <form action="./edit.php?id=<?= $post->id ?>" method="POST">
        <div>
            <label>
                タイトル<br>
                <input type="text" name="title" value="<?= htmlspecialchars($post->title) ?>">
            </label>
        </div>
        <div>
            <label>
                本文<br>
                <textarea name="body"><?= htmlspecialchars($post->body) ?></textarea>
            </label>
        </div>
        <div>
            <label>
                カテゴリ<br>
                <select name="category">
                    <?php
                    
                    $categories = ['技術', '雑記', 'ニュース', 'その他'];


                    foreach ($categories as $cat):
                        $selected = ($post->category === $cat) ? 'selected' : '';
                    ?>
                        <option value="<?= htmlspecialchars($cat) ?>" <?= $selected ?>>
                            <?= htmlspecialchars($cat) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <div>
            <input type="submit" value="更新" name="submit-button">
        </div>
    </form>
    <div>
        <a href="../index.php">一覧に戻る</a>
    </div>
<?php
require_once __DIR__ . '/../includes/footer.php';
