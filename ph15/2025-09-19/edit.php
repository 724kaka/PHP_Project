<?php
// 【修正】session_start()をファイルの先頭に移動
session_start();

require_once './functions/student.php';

// ログインしてなければ、ログインページに飛ばす
if (!isset($_SESSION['student'])) {
    header('Location: ./login.php');
    exit;
}

// 現在のログイン情報をセッションから取得
$currentStudent = $_SESSION['student'];
$errors = [];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // フォームからの入力を受け取る
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $passwordConf = $_POST['password-conf'] ?? '';
    $year = $_POST['year'] ?? '';
    $finalYear = $_POST['final-year'] ?? '';
    $failedSubjects = $_POST['failed-subjects'] ?? [];

    // 入力チェック
    if (empty($name)) $errors[] = '氏名を入力してください。';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = '有効なEmailアドレスを入力してください。';
    // パスワードが入力されている場合のみ、バリデーションを行う
    if (!empty($password) && $password !== $passwordConf) {
        $errors[] = '新しいパスワードが一致しません。';
    }

    if (empty($errors)) {
        // パスワードが入力されていればハッシュ化、されていなければ元のパスワードを維持
        $hashedPassword = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : $currentStudent['password'];

        $tuitionFee = getTuitionFee((int)$year, $year === $finalYear, count($failedSubjects));
        $isFinalYear = ($year === $finalYear);

        $updatedStudent = [
            'number' => $currentStudent['number'], // 学籍番号は変更しない
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'year' => $year,
            'isFinalYear' => $isFinalYear ? '1' : '0',
            'failedSubjects' => implode(',', $failedSubjects),
            'tuitionFee' => $tuitionFee,
        ];

        // 学生情報を更新
        if (updateStudent($updatedStudent)) {
            // セッション情報も更新
            $_SESSION['student'] = $updatedStudent;
            $successMessage = '登録情報を更新しました。';
            // 現在の情報を更新後のものにする
            $currentStudent = $updatedStudent;
        } else {
            $errors[] = '情報の更新に失敗しました。';
        }
    }
}


require_once './_header.php';
?>

<div class="card">
    <div class="card-header">
        登録情報変更
    </div>
    <div class="card-body">
        <?php if ($successMessage): ?>
            <div class="alert alert-success"><?php echo $successMessage; ?></div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="./edit.php" method="POST">
            <div class="mb-3">
                <label class="form-label">学籍番号 (変更不可)</label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($currentStudent['number'], ENT_QUOTES, 'UTF-8'); ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">氏名</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($currentStudent['name'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($currentStudent['email'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
             <hr>
            <p class="text-muted">パスワードを変更する場合のみ入力してください。</p>
            <div class="mb-3">
                <label for="password" class="form-label">新しいパスワード</label>
                <input type="password" class="form-control" id="password" name="password">
            </div>
            <div class="mb-3">
                <label for="password-conf" class="form-label">新しいパスワード（確認）</label>
                <input type="password" class="form-control" id="password-conf" name="password-conf">
            </div>
             <hr>
             <div class="mb-3">
                <label for="year" class="form-label">学年</label>
                <select class="form-select" id="year" name="year">
                    <?php for($i = 1; $i <= 4; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php if ($i == $currentStudent['year']) echo 'selected'; ?>><?php echo $i; ?>年</option>
                    <?php endfor; ?>
                </select>
            </div>
             <!-- 他の項目も同様に現在の値で表示 -->
            <button type="submit" class="btn btn-primary">更新</button>
        </form>
    </div>
</div>

<?php require_once './_footer.php'; ?>

