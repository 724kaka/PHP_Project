<?php

require_once __DIR__ . '/classes/Student.php';
require_once __DIR__ . '/classes/StudentDAO.php';

session_start();

if (!isset($_SESSION['student'])) {
    header('Location: ./register.php');
    exit;
}


/** @var Student $student */
$student = $_SESSION['student'];
error_log('CONFIRM SESSION student: ' . print_r($student, true));

if (!($student instanceof Student)) {
    unset($_SESSION['student']);
    header('Location: ./register.php');
    exit;
}

if (isset($_POST['submit-button'])) {
    $studentDAO = new StudentDAO();
    $studentDAO->save($student);
    unset($_SESSION['student']);

    $_SESSION['studentNumber'] = $student->number;
    header('Location: ./my-page.php');
    exit;
}

require_once __DIR__ . '/includes/header.php'; // ヘッダーの共通化

?>
<h1>確認画面</h1>
<form action="./confirm.php" method="post">
    <div>
        学籍番号:
        <?= htmlspecialchars($student->number ?? '') ?>
    </div>

    <div>
        氏名:
        <?= htmlspecialchars($student->name ?? '') ?>
    </div>

    <div>
        誕生日:
        <?= htmlspecialchars($student->birthday ?? '') ?>
    </div>

    <div>
        住所:
        <?= htmlspecialchars($student->address ?? '') ?>
    </div>

    <div>
        パスワード:
        <?= htmlspecialchars($student->password ?? '') ?>
    </div>
    <div>
        学年:<?= htmlspecialchars($student->year ?? '') ?>年生
    </div>
    <div>
        学費:<?= htmlspecialchars($student->tuitionFee ?? '') ?>円
    </div>
    <div>
        <input type="submit" name="submit-button" value="登録">
    </div>
    <div>
        <a href="./register.php">戻る</a>
    </div>
</form>

<?php

require_once __DIR__ . '/includes/footer.php'; // フッターの共通化

?>
