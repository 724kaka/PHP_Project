<?php

require_once './functions/student.php';

session_start();

$studentNumber = $_SESSION['studentNumber'] ?? null;
$student = null;
if (!is_null($studentNumber)) {
    // セッションに学籍番号がある場合（ログインしている場合）
    $student = getStudent($studentNumber);
} else {
    //セッションがない場合、クッキーにログイントークンがあるか確認する
    $LoginToken = $_COOKIE['loginToken'] ?? null;

    if (is_null($LoginToken)) {
        header('Location: ./login.php');
        die;
    }

    $student = getStudentByLoginToken($LoginToken);

    if (is_null($student)) {
        header('Location: ./login.php');
        die;
    }
    
    // ログイントークンに紐づく学生情報が見つかった場合、セッションに学籍番号を保存する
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
