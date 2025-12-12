<?php

require_once 'search-functions.php';

// isset は変数があるかチェックする
// true 変数がある
// false 変数がない
var_dump(isset($_GET['search']));

//「！」は boolean を反対にする
// false　の場合 if の文の中が実行される
if (!isset($_GET['search']) || empty($_GET['search'])){
    echo '検索キーワードが入力されてません';
    die;
}

$search = $_GET['search'];
$fruits = searchFruits($search);


?>
<html>

<body>
    <h1>検索結果</h1>
    <div>検索キーワード:  <?= $search ?></div>
    <ul>
        <?php foreach ($fruits as $fruit): ?>
        <li>
            <?= $fruit ?>
        </li>
        <?php endforeach ?>
    </ul>
</body>
</html>
