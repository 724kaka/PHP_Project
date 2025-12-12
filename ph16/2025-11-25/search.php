<?php

// mysqlに接続する
$pdo = new PDO(
    'mysql:charset=UTF8;dbname=ph16_blog;host=localhost',
    'root',
    'password'
);

$blogs = [];

if (isset($_GET['submit-button'])) {
    $id = $_GET['id'];
    // SQLの中に変数を使う場合は prepare を使う
    $statement = $pdo->prepare("SELECT * FROM blogs WHERE id = :id");
    $statement->execute([
        ':id' => $id,
    ]);
    foreach ($statement as $row) {
        $blogs[] = $row;
    }
}

?>
<html>

<body>
    <h1>ID検索</h1>
    <form action="./search.php" method="GET">
        <div>
            ID:
            <input type="text" name="id">
            <input type="submit" name="submit-button">
        </div>
    </form>
    <h2>検索結果</h2>
    <?php foreach ($blogs as $blog): ?>
        <div>
            <p><?= $blog['id'] ?></p>
            <p><?= $blog['title'] ?></p>
            <p><?= $blog['body'] ?></p>
        </div>
        <hr>
    <?php endforeach ?>
</body>

</html>
