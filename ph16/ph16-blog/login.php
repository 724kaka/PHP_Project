<?php

require_once __DIR__ . '/classes/Auth.php';

session_start();

$error = [];

$studentNumber = 'THS';

if (isset($_POST['submit-button'])) {
    $studentNumber = $_POST['student-number'];
    $password = $_POST['password'];
    $remember = $_POST['remember'] ?? null;
    $csrfToken = $_POST['csrf-token'] ?? null;

    if (
        empty($csrfToken) ||
        !isset($_SESSION['csrfToken']) ||
        $csrfToken !== $_SESSION['csrfToken']
    ) {
        http_response_code(400);
        die('CSRFトークンが一致していません');
    }

    if (empty($studentNumber)) {
        $error['studentNumber'] = '学籍番号を入力してください';
    } else if (!preg_match('/THS\d{5}/', $studentNumber)) {
        // 正規表現でTHS数字5桁かチェックする
        $error['studentNumber'] = '正しい学籍番号を入力してください';
    }
    if (empty($password)) {
        $error['password'] = 'パスワードを入力してください';
    } else if (strlen($password) < 4) {
        $error['password'] = 'パスワードは4文字以上で入力してください';
    }

    // エラーが空のときだけlogin処理をする
    if (empty($error)) {
        $auth = new Auth();
        $student = $auth->login($studentNumber, $password);

        if (!is_null($student)) {
            $_SESSION['studentNumber'] = $studentNumber;

            if (!is_null($remember)) {
                setcookie('loginToken', $student->loginToken, time() + 60 * 60 * 24, '/');
            }

            header('Location: ./my-page.php');
            exit;
        }

        $error['result'] = 'ログインに失敗しました';
    }
}

// ランダムな値を生成
$csrfToken = bin2hex(random_bytes(16));
// セッションに保存しておく
$_SESSION['csrfToken'] = $csrfToken;

require_once __DIR__ . '/includes/header.php'; // <--- 新增

?>
<html>

<body>
    <h1>ログインフォーム</h1>
    <?php if (isset($error['result'])): ?>
        <div style="color: red;">
            <?= $error['result'] ?>
        </div>
    <?php endif ?>
    <form action="./login.php" method="POST">
        <div>
            学籍番号:
            <input type="text" name="student-number" value="<?= $studentNumber ?>">
            <?php if (isset($error['studentNumber'])): ?>
                <div style="color: red">
                    <?= $error['studentNumber'] ?>
                </div>
            <?php endif ?>
        </div>
        <div>
            パスワード:
            <input type="password" name="password">
            <?php if (isset($error['password'])): ?>
                <div style="color: red">
                    <?= $error['password'] ?>
                </div>
            <?php endif ?>
        </div>
        <div>
            <input type="checkbox" name="remember[]" value="1">
            ログイン状態を保存する
        </div>
        <div>
            <input type="hidden" name="csrf-token" value="<?= $csrfToken ?>">
            <input type="submit" value="ログイン" name="submit-button">
        </div>
    </form>
    <div>
        <a href="./register.php">新規登録</a>
    </div>
</body>

</html>

<?php
// フッターをインクルード
require_once __DIR__ . '/includes/footer.php'; // <--- 新增
?>
