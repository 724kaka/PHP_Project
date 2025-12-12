<?php
require_once './functions/student.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 入力値を取得
    $studentNumber = $_POST['student-number'] ?? '';
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $passwordConf = $_POST['password-conf'] ?? '';
    $year = $_POST['year'] ?? '';
    $finalYear = $_POST['final-year'] ?? '';
    $failedSubjects = $_POST['failed-subjects'] ?? [];

    // 入力チェック
    if (empty($studentNumber)) $errors[] = '学籍番号を入力してください。';
    if (empty($name)) $errors[] = '氏名を入力してください。';
    if (empty($email)) $errors[] = 'Emailを入力してください。';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = '有効なEmailアドレスを入力してください。';
    if (empty($password)) $errors[] = 'パスワードを入力してください。';
    if ($password !== $passwordConf) $errors[] = 'パスワードが一致しません。';

    // エラーがなければ登録処理
    if (empty($errors)) {
        // パスワードをハッシュ化
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $tuitionFee = getTuitionFee((int)$year, $year === $finalYear, count($failedSubjects));
        $isFinalYear = ($year === $finalYear);

        $student = [
            'number' => $studentNumber,
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'year' => $year,
            'isFinalYear' => $isFinalYear ? '1' : '0', // CSV保存のため 0 or 1
            'failedSubjects' => implode(',', $failedSubjects), // 配列をカンマ区切りの文字列に
            'tuitionFee' => $tuitionFee,
        ];

        saveStudent($student);

        // ログインページにリダイレクト
        header('Location: ./login.php');
        exit;
    }
}

require_once './_header.php';
?>

<div class="card">
    <div class="card-header">
        学生新規登録フォーム
    </div>
    <div class="card-body">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="./register.php" method="POST">
            <div class="mb-3">
                <label for="student-number" class="form-label">学籍番号</label>
                <input type="text" class="form-control" id="student-number" name="student-number" value="<?php echo htmlspecialchars($studentNumber ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>
             <div class="mb-3">
                <label for="name" class="form-label">氏名</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>
             <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">パスワード</label>
                <input type="password" class="form-control" id="password" name="password">
            </div>
             <div class="mb-3">
                <label for="password-conf" class="form-label">パスワード（確認）</label>
                <input type="password" class="form-control" id="password-conf" name="password-conf">
            </div>
            <div class="mb-3">
                <label for="year" class="form-label">学年</label>
                <select class="form-select" id="year" name="year">
                    <option value="1">1年</option>
                    <option value="2" selected>2年</option>
                    <option value="3">3年</option>
                    <option value="4">4年</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">課程</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="final-year" id="final-year-2" value="2" checked>
                    <label class="form-check-label" for="final-year-2">2年制</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="final-year" id="final-year-4" value="4">
                    <label class="form-check-label" for="final-year-4">4年制</label>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">科目留年</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="failed-subjects[]" value="PHP" id="fs-php">
                    <label class="form-check-label" for="fs-php">PHP</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="failed-subjects[]" value="HTML" id="fs-html">
                    <label class="form-check-label" for="fs-html">HTML</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="failed-subjects[]" value="WordPress" id="fs-wp">
                    <label class="form-check-label" for="fs-wp">WordPress</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">登録</button>
        </form>
    </div>
</div>

<?php require_once './_footer.php'; ?>
