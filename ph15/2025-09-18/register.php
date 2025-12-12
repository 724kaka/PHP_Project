<?php

// 他のPHPファイルを読み込む
require_once './functions/student.php';

// セッションを使う場合は忘れず書く
session_start();

// ↓POSTでフォーム送信した値が入る
// var_dump($_POST);

// isset: 変数がセットされてるかチェックする
// submit-button が送信されてるかチェックしてる
if (isset($_POST['submit-button'])) {
    // フォームに入力された学籍番号を取得する
    $studentNumber = $_POST['student-number'];
    // var_dump($studentNumber);
    $password = $_POST['password'];
    $year = $_POST['year'];
    $finalYear = $_POST['final-year'];
    // 科目留年がチェックされずに送信されたら空の配列を入れる
    $failedSubjects = $_POST['failed-subjects'] ?? [];

    $tuitionFee = getTuitionFee($year, $year === $finalYear, count($failedSubjects));

    $student = [
        'number' => $studentNumber,
        'password' => $password,
        'tuitionFee' => $tuitionFee,
        'year' => $year,
    ];

    saveStudent($student);

    // セッションにデータを保存する
    // サーバーに一時的にデータを保存しておく機能
    $_SESSION['studentNumber'] = $studentNumber;
    header('Location: ./my-page.php');
    exit;
}

?>
<html>

<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <h1>学生登録フォーム</h1>
    <form action="./register.php" method="POST">
        <div class="col-4">
            学籍番号:
            <input type="text" name="student-number">
        </div>
        <div>
            パスワード:
            <input type="password" name="password">
        </div>
        <div>
            学年:
            <select name="year">
                <option value="1">1年</option>
                <option value="2" selected>2年</option>
                <option value="3">3年</option>
                <option value="4">4年</option>
            </select>
        </div>
        <div>
            <input type="radio" name="final-year" value="2" checked>
            2年制
            <input type="radio" name="final-year" value="4">
            4年制
        </div>
        <div>
            科目留年:
            <input type="checkbox" name="failed-subjects[]" value="PHP">
            PHP
            <input type="checkbox" name="failed-subjects[]" value="HTML">
            HTML
            <input type="checkbox" name="failed-subjects[]" value="WordPress">
            WordPress
        </div>
        <div>
            <input type="submit" value="登録" name="submit-button">
        </div>
    </form>
</body>

</html>
