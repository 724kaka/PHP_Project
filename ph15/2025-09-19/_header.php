<?php
// session_start() は各ページの先頭に移動したため、ここでは不要です

// ログイン状態に応じてナビゲーションメニューを切り替える
$isLoggedIn = isset($_SESSION['student']);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>学生情報システム</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 800px;
        }
        .card {
            margin-top: 20px;
        }
        .navbar {
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo $isLoggedIn ? 'my-page.php' : 'login.php'; ?>">学生情報システム</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if ($isLoggedIn) : ?>
                        <li class="nav-item">
                            <a class="nav-link active" href="my-page.php">マイページ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="edit.php">情報変更</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">ログアウト</a>
                        </li>
                    <?php else : ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">ログイン</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">新規登録</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container">

