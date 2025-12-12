<?php

require_once __DIR__ . '/classes/Auth.php';

$auth = new Auth();
$student = $auth->getLoggedInStudent();

if (is_null($student)) {
    header('Location: ./login.php');
    die;
}

require_once __DIR__ . '/includes/header.php'; // <--- 新增

?>
<html>

<body>
    <h1>マイページ</h1>
    <div>
        氏名:<?= $student->name ?>
    </div>
    <div>
        誕生日:<?= $student->birthday ?>
    </div>
    <div>
        住所:<?= $student->address ?>
    </div>
    <div>
        学籍番号:<?= $student->number ?>
    </div>
    <div>
        学年:<?= $student->year ?>年生
    </div>
    <div>
        学費:<?= $student->tuitionFee ?>円
    </div>
<div>
        <a href="./student-edit.php">変更</a>
    </div>
    <div>
        <a href="./logout.php">ログアウト</a>
    </div>
    <div>
        <a href="./index.php">投稿一覧</a>
    </div>
</body>

</html>
<?php
// フッターをインクルード
require_once __DIR__ . '/includes/footer.php'; // <--- 新增
?>
