<?php

require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/PostDAO.php';


$auth = new Auth();
$student = $auth->getLoggedInStudent();


if (is_null($student)) {
    header('Location: ../login.php');
    exit;
}

// 1. URLから削除対象のIDを取得
$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $postDAO = new PostDAO();
    $post = $postDAO->get($id); // 獲取文章資訊，包含作者 student_number

    // 2. 権限チェック：記事が存在し、かつ記事の作者が現在のユーザーであるか確認
    if (!is_null($post) && $post->studentNumber === $student->number) {

        // 3. 実行：権限があれば削除処理を実行
        $postDAO->delete($id);

    } else {
        // 権限がない場合、エラー処理または静かにリダイレクト
        // 実際にはエラーメッセージを表示すべきですが、ここではシンプルにリダイレクトします
    }
}

// 4. 処理後、記事一覧へ戻る
header('Location: ../index.php');
exit;

?>
