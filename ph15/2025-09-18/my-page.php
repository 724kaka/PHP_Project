<?php

require_once './functions/student.php';

session_start();

// var_dump($_SESSION);

// セッションがない場合はログインページにリダイレクト
if (!isset($_SESSION['studentNumber'])) {
    header('Location: ./login.php');
    exit;
}

// セッションからデータを取得する
$studentNumber = $_SESSION['studentNumber'];

$student = getStudent($studentNumber);

?>
<html>

<body>
    <h1>マイページ</h1>
    <div>
        学籍番号:<?= $studentNumber ?>
    </div>
    <div>
        学年:<?= $student['year'] ?>年生
    </div>
    <div>
        学費:
    </div>
    <div>
        <a href="./logout.php">ログアウト</a>
    </div>
</body>

</html>
