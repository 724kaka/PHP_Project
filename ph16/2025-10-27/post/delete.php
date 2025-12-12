<?php

require_once __DIR__ . '/../functions/post.php';
require_once __DIR__ . '/../functions/student.php';

$student = auth();

if (is_null($student)) {
    header('Location: ../login.php');
    exit;
}

$id = $_GET['id'] ?? null;

if (is_null($id)) {
    header('Location: ../index.php');
    exit;
}

if (!isAuthor($id, $student['number'])) {
    exit('権限がありません');
}

deletePost($id);

echo '削除しました';
