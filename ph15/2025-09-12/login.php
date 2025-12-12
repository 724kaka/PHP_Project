<?php

// このファイルのフォルダの絶対パスが入ってる定数
// echo __DIR__;

require_once './functions/student.php';

// エラーを表示する用
$error = [];

// 入力された学籍番号が消えないようにしたい
// 初期値ではTHSを入れておく
$studentNumber = 'THS';

if (isset($_POST['submit-button'])) {
    $studentNumber = $_POST['student-number'];
    $password = $_POST['password'];

    if (empty($studentNumber)) {
        $error['studentNumber'] = '学籍番号を入力してください';
    }
    if (empty($password)) {
        $error['password'] = 'パスワードを入力してください';
    }

    // エラーが空のときだけlogin処理をする
    if (empty($error)) {
        $student = login($studentNumber, $password);

        if (!is_null($student)) {
            // リダイレクト（他のページに飛ばす）
            header('Location: ./my-page.php');
            // このページのPHPの処理を終了する
            exit;
        }

        $error['result'] = 'ログインに失敗しました';
    }
}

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
            <input type="password" name="password" required>
            <?php if (isset($error['password'])): ?>
                <div style="color: red">
                    <?= $error['password'] ?>
                </div>
            <?php endif ?>
        </div>
        <div>
            <input type="submit" value="ログイン" name="submit-button">
        </div>
    </form>
</body>

</html>
