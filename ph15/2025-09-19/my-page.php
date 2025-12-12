<?php
// 【修正】session_start()をファイルの先頭に移動
session_start();

require_once './functions/student.php';

// ログインしてなければ、ログインページに飛ばす
if (!isset($_SESSION['student'])) {
    header('Location: ./login.php');
    exit;
}

$student = $_SESSION['student'];

require_once './_header.php';
?>

<div class="card">
    <div class="card-header">
        マイページ
    </div>
    <div class="card-body">
        <h5 class="card-title">ようこそ、<?php echo htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8'); ?>さん。</h5>
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>学籍番号:</strong> <?php echo htmlspecialchars($student['number'], ENT_QUOTES, 'UTF-8'); ?></li>
            <li class="list-group-item"><strong>Email:</strong> <?php echo htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8'); ?></li>
            <li class="list-group-item"><strong>学年:</strong> <?php echo htmlspecialchars($student['year'], ENT_QUOTES, 'UTF-8'); ?>年</li>
            <li class="list-group-item"><strong>あなたの学費:</strong> <span class="text-danger fw-bold"><?php echo number_format((int)$student['tuitionFee']); ?>円</span></li>
        </ul>
        <a href="edit.php" class="btn btn-primary mt-3">登録情報を変更する</a>
    </div>
</div>

<?php require_once './_footer.php'; ?>

