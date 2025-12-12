<?php

require_once './functions/student.php';

session_start();


$studentNumber = $_SESSION['studentNumber']
    ?? $_COOKIE['studentNumber']
    ?? null;

if (is_null($studentNumber)) {
    header('Location: ./login.php');
    exit;
}
$_SESSION['studentNumber'] = $studentNumber;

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
        <a href="./edit.php">変更</a>
    </div>
    <div>
        <a href="./logout.php">ログアウト</a>
    </div>
</body>

</html>
