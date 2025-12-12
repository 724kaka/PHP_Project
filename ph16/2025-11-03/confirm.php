<?php

require_once __DIR__ . '/functions/student.php';

session_start();

// セッションがない場合は登録画面にリダイレクト
if (!isset($_SESSION['student'])) {
    header('Location: ./register.php');
    exit;
}

$student = $_SESSION['student'];

// 登録ボタンが押さたら実行される
if (isset($_POST['submit-button'])) {
    saveStudent($student);
    // 保存後はセッションの入力データを削除
    unset($_SESSION['student']);

    $_SESSION['studentNumber'] = $student['number'];
    header('Location: ./my-page.php');
    exit;
}

?>
<html>

<body>
    <h1>確認画面</h1>
    <form action="./confirm.php" method="post">
        <div>
            学籍番号:
            <?= $student['number'] ?>
        </div>
        <div>
            パスワード:
            <?= $student['password'] ?>
        </div>
        <div>
            学年:<?= $student['year'] ?>年生
        </div>
        <div>
            学費:<?= $student['tuitionFee'] ?>円
        </div>
        <div>
            <input type="submit" name="submit-button" value="登録">
        </div>
        <div>
            <a href="./register.php">戻る</a>
        </div>
    </form>
</body>

</html>
