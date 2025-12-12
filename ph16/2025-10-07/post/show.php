<?php

require_once __DIR__ . '/../functions/post.php';

$id = $_GET['id'];
$post = getPost($id);

?>
<html>

<body>
    <h1>
        <?= $post['title'] ?>
    </h1>
    <div>
        <?= $post['body'] ?>
    </div>
</body>

</html>
