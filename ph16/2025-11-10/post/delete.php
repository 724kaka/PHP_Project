<?php

require_once __DIR__ . '/../classes/PostDAO.php';
require_once __DIR__ . '/../functions/student.php';

$student = auth();

if (is_null($student)) {
    header('Location: ../login.php');
    exit;
}

$id = intval($_GET['id']);

$postDAO = new PostDAO();
$post = $postDAO->get($id);

if (!$post->isAuthor()) {
    exit('権限がありません');
}

$postDAO->delete($id);


echo '削除しました';
