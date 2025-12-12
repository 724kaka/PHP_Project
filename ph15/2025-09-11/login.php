<?php
// セッションを開始します。これはPHPコードの先頭に書く必要があります。
session_start();

require_once './functions/student.php';

// エラーメッセージを保存する変数を初期化
$errorMessage = '';

// フォームが送信されたかチェック
if (isset($_POST['submit-button'])) {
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
        $errorMessage = 'ログインに失敗しました';
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログインフォーム</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h1 class="card-title text-center mb-4">ログイン</h1>

                        <?php // エラーメッセージがあれば表示する ?>
                        <?php if ($errorMessage): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php endif; ?>

                        <form action="./login.php" method="POST">
                            <div class="mb-3">
                                <label for="student-number" class="form-label">学籍番号</label>
                                <input type="text" class="form-control" id="student-number" name="student-number" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">パスワード</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary" name="submit-button">ログイン</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <p>アカウントをお持ちでないですか？ <a href="register.php">学生登録はこちら</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

