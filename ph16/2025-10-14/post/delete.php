<?php
require_once '../functions/student.php';
require_once '../functions/post.php';

$student = auth();
if (is_null($student)) {
    header('Location: ../login.php');
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: ../my-page.php');
    exit;
}

$result = deletePost($id, $student['number']);
if ($result) {
    header('Location: ../my-page.php?deleted=1');
} else {
    header('Location: ../my-page.php?error=権限がありません');
}
exit;
