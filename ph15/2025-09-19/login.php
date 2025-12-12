<?php
// 【修正】session_start()をファイルの先頭に移動
session_start();

require_once './functions/student.php';

$errorMessage = '';
$studentNumber = '';

// このファイルはログイン状態では表示させない
if (isset($_SESSION['student'])) {
    header('Location: ./my-page.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentNumber = $_POST['student-number'];
    $password = $_POST['password'];

    $student = login($studentNumber, $password);

    if (!is_null($student)) {
        // ログイン成功
        $_SESSION['student'] = $student;
        header('Location: ./my-page.php');
        exit;
    } else {
        // ログイン失敗
        $errorMessage = '学籍番号またはパスワードが正しくありません。';
    }
}

require_once './_header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header">
                ログインフォーム
            </div>
            <div class="card-body">
                <?php if ($errorMessage): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form action="./login.php" method="POST">
                    <div class="mb-3">
                        <label for="student-number" class="form-label">学籍番号</label>
                        <input type="text" class="form-control" id="student-number" name="student-number" value="<?php echo htmlspecialchars($studentNumber, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">パスワード</label>
                        <input type="password" class="form-control" id="password" name="password">
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">ログイン</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center">
                <a href="register.php">新規登録はこちら</a>
            </div>
        </div>
    </div>
</div>

<?php require_once './_footer.php'; ?>

