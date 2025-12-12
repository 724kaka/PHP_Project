<?php

require_once __DIR__ . '/classes/Student.php';

session_start();


$studentNumber = 'THS';
$year = '';
$name = '';
$birthday = '';
$address = '';
$password = '';

// セッションに学生情報がある場合（確認画面から戻ってきた場合）
if (isset($_SESSION['student'])) {
    error_log('REGISTER SESSION student: ' . print_r($_SESSION['student'], true));
    /** @var Student $student */
    $student = $_SESSION['student'];
    $studentNumber = $student->number;
    $name = $student->name;
    $birthday = $student->birthday;
    $address = $student->address;
    $year = $student->year;
    $password = $student->password;
}

if (isset($_POST['submit-button'])) {
    $student = new Student();

    $student->number = $_POST['student-number'];
    $student->password = $_POST['password'];
    $student->year = (int) $_POST['year'];
    $student->name = $_POST['name'] ?? '';
    $student->birthday = $_POST['birthday'] ?? '';
    $student->address = $_POST['address'] ?? '';


    $finalYear = $_POST['final-year'];
    // 科目留年がチェックされずに送信されたら空の配列を入れる
    $failedSubjects = $_POST['failed-subjects'] ?? [];

    $student->tuitionFee = $student->calcTuitionFee(
        (int)$student->year === (int)$finalYear,
        count($failedSubjects)
    );

    require_once __DIR__ . '/classes/Student.php';

    $_SESSION['student'] = $student;
    header('Location: ./confirm.php');
    exit;
}

require_once __DIR__ . '/includes/header.php'; // <--- 新增

?>

<h1>学生登録フォーム</h1>
<form action="./register.php" method="POST">
    <div class="col-4">
        学籍番号:
        <input type="text" name="student-number" value="<?= htmlspecialchars($studentNumber) ?>">
    </div>

    <div>
        氏名:
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
    </div>

    <div>
        誕生日:
        <input type="date" name="birthday" value="<?= htmlspecialchars($birthday) ?>">
    </div>

    <div>
        住所:
        <input type="text" name="address" value="<?= htmlspecialchars($address) ?>">
    </div>

    <div>
        パスワード:
        <input type="password" name="password" value="<?= htmlspecialchars($password ?? '') ?>">
    </div>
    <div>
        学年:
        <select name="year">
            <option value="1" <?= $year == '1' ? 'selected' : '' ?>>1年</option>
            <option value="2" <?= $year == '2' || empty($year) ? 'selected' : '' ?>>2年</option>
            <option value="3" <?= $year == '3' ? 'selected' : '' ?>>3年</option>
            <option value="4" <?= $year == '4' ? 'selected' : '' ?>>4年</option>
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


<?php
// フッターをインクルード
require_once __DIR__ . '/includes/footer.php'; // <--- 新增
?>
