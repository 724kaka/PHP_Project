<?php

// http_response_code(500);
//header('Content-Type: text/plain');

// フォームが入力されたか判定する
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 入力されたメールアドレスを取得
    $email = $_POST['email'];

    if (empty($email)) {
        http_response_code(400);
        echo 'メールアドレスを入力してください';
    } else {
        // メールアドレスが入力されてたら
        // 自動で complete.php に移動する（リダイレクト）
        header('Location: ./complete.php');
    }
}

?>
<html>

<body>
    <h1>会員登録フォーム</h1>
    <!-- action: データを送る先, method: データを送る方法 -->
    <form action="./index.php" method="POST">
        メールアドレス:<input type="text" name="email">
        <input type="submit" value="登録">
    </form>
</body>

</html>
