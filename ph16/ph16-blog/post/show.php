<?php

require_once __DIR__ . '/../classes/Post.php';
require_once __DIR__ . '/../classes/PostDAO.php';

$id = intval($_GET['id']);
$postDAO = new PostDAO();
$post = $postDAO->get($id);

require_once __DIR__ . '/../includes/header.php';

?>
<html>

<body>
    <h1>
        <?= $post->title ?>
    </h1>
    <div>
        <?= $post->body ?>
    </div>
    <div>
        <a href="../index.php">記事一覧へ戻る</a>
    </div>
</body>

</html>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
