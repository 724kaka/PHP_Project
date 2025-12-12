<?php

require_once './functions/student.php';

session_start();

$studentNumber = $_SESSION['studentNumber'] ?? null;
$student = null;

if (!is_null($studentNumber)) {
    // セッションにstudentNumberがある場合
    $student = getStudent($studentNumber);
} else {
    // セッションがない場合はcookieを使う
    $loginToken = $_COOKIE['loginToken'] ?? null;

    if (is_null($loginToken)) {
        header('Location: ./login.php');
        die;
    }

    $student = getStudentByLoginToken($loginToken);

    if (is_null($student)) {
        header('Location: ./login.php');
        die;
    }

    $studentNumber = $student['number'];
    $_SESSION['studentNumber'] = $studentNumber;
}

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
        学費:<?= $student['tuitionFee'] ?>円
    </div>
    <div>
        <a href="./edit.php">変更</a>
    </div>
    <div>
        <a href="./logout.php">ログアウト</a>
    </div>
</body>

</html>
