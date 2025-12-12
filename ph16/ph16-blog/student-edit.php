<?php

require_once __DIR__ . '/classes/Auth.php';
require_once __DIR__ . '/classes/StudentDAO.php';
require_once __DIR__ . '/classes/Student.php';

$auth = new Auth();
$student = $auth->getLoggedInStudent();

if (is_null($student)) {
    header('Location: ./login.php');
    exit;
}

$year = $student->year;

if (isset($_POST['submit-button'])) {
    // TODO: 編集機能を完成させる
    $student->name = $_POST['name'];
    $student->birthday = $_POST['birthday']; // ここを修正
    $student->address = $_POST['address'];
    $student->year = (int) $_POST['year'];
    $finalYear = $_POST['final-year'];
    $failedSubjects = $_POST['failed-subjects'] ?? [];

    $tuitionFee = $student->calcTuitionFee(
        isFinalYear: $student->year === (int) $finalYear, // $finalYearをキャスト
        failedSubject: count($failedSubjects)
    );
    $student->tuitionFee = $tuitionFee;

    // DBに保存
    $studentDAO = new StudentDAO();
    // 変数名が間違っていた部分を修正してDBに保存
    $studentDAO->update(student: $student);


    header('Location: ./my-page.php');
    exit;
}

require_once __DIR__ . '/includes/header.php';

?>
<html>

<body>
    <h1>変更フォーム</h1>
    <form action="./edit.php" method="POST">
    <div>
            氏名:
            <input type="text" name="name" value="<?= htmlspecialchars($student->name) ?>">
        </div>

        <div>
            誕生日:
            <input type="date" name="birthday" value="<?= htmlspecialchars($student->birthday) ?>">
        </div>

        <div>
            住所:
            <input type="text" name="address" value="<?= htmlspecialchars($student->address) ?>">
        </div>
    <div>
            学年:
            <select name="year">
                <option value="1" <?= $year === 1 ? 'selected' : '' ?>>1年</option>
                <option value="2" <?= $year === 2 || empty($year) ? 'selected' : '' ?>>2年</option>
                <option value="3" <?= $year === 3 ? 'selected' : '' ?>>3年</option>
                <option value="4" <?= $year === 4 ? 'selected' : '' ?>>4年</option>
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

<?php
// フッターをインクルード
require_once __DIR__ . '/includes/footer.php';
?>
