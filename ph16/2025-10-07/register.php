<?php

require_once './functions/student.php';

session_start();

$studentNumber = 'THS';
$year = '';

// セッションに学生情報がある場合（確認画面から戻ってきた場合）
if (isset($_SESSION['student'])) {
    $student = $_SESSION['student'];
    $studentNumber = $student['number'];
    $year = $student['year'];
}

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

    // セッションにデータを保存する
    $_SESSION['student'] = $student;
    header('Location: ./confirm.php');
    exit;
}

?>
<html>

<body>
    <h1>学生登録フォーム</h1>
    <form action="./register.php" method="POST">
        <div class="col-4">
            学籍番号:
            <input type="text" name="student-number" value="<?= $studentNumber ?>">
        </div>
        <div>
            パスワード:
            <input type="password" name="password">
        </div>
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
            <input type="submit" value="確認する" name="submit-button">
        </div>
    </form>
    <div>
        <a href="./login.php">ログイン</a>
    </div>
</body>

</html>
