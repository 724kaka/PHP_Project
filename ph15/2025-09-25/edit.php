<?php

// 他のPHPファイルを読み込む
require_once './functions/student.php';

// セッションを使う場合は忘れず書く
session_start();

if (!isset($_SESSION['studentNumber'])) {
    header('Location: ./login.php');
    exit;
}

$studentNumber = $_SESSION['studentNumber'];
$student = getStudent($studentNumber);
$year = $student['year'];

if (isset($_POST['submit-button'])) {
    $year = $_POST['year'];
    $finalYear = $_POST['final-year'];
    $failedSubjects = $_POST['failed-subjects'] ?? [];
    $tuitionFee = getTuitionFee($year, $year === $finalYear, count($failedSubjects));

    editStudent($studentNumber, $year, $tuitionFee);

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
    <h1>変更フォーム</h1>
    <form action="./edit.php" method="POST">
        <div>
            学年:
            <select name="year">
                <option value="1" <?= $year === '1' ? 'selected' : '' ?>>1年</option>
                <option value="2" <?= $year === '2' || empty($year) ? 'selected' : '' ?>>2年</option>
                <option value="3" <?= $year === '3' ? 'selected' : '' ?>>3年</option>
                <option value="4" <?= $year === '4' ? 'selected' : '' ?>>4年</option>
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
            <input type="submit" value="変更する" name="submit-button">
        </div>
    </form>
    <div>
        <a href="./my-page.php">戻る</a>
    </div>
</body>

</html>
