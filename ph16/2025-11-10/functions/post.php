<?php

require_once __DIR__ . '/student.php';

function savePost(array $post): void
{
    $file = fopen(__DIR__ . '/../posts.csv', 'a');
    fputcsv($file, [
        getNewId(),
        $post['title'],
        $post['body'],
        $post['author'],
    ], escape: '\\');
    fclose($file);
}

function getPosts(): array
{
    $posts = [];
    $file = fopen(__DIR__ . '/../posts.csv', 'r');

    while (!feof($file)) {
        $line = fgetcsv($file, escape: '\\');
        if (empty($line)) {
            break;
        }
        $post = [
            'id' => $line[0],
            'title' => $line[1],
            'body' => $line[2],
            'author' => $line[3],
        ];
        $posts[] = $post;
    }
    fclose($file);

    return $posts;
}

function getNewId(): int
{
    $posts = getPosts();
    $maxId = 0;
    foreach ($posts as $post) {
        if ($post['id'] > $maxId) {
            $maxId = $post['id'];
        }
    }
    return $maxId + 1;
}

function getPost(int|string $id): ?array
{
    $posts = getPosts();

    foreach ($posts as $post) {
        if (intval($post['id']) === intval($id)) {
            return $post;
        }
    }

    return null;
}

function getPostsByAuthor(string $author): array
{
    $allPosts = getPosts();
    $posts = [];
    foreach ($allPosts as $post) {
        if ($post['author'] === $author) {
            $posts[] = $post;
        }
    }
    return $posts;
}

function isAuthor(int|string $id, string $author): bool
{
    $post = getPost($id);
    return $post['author'] === $author;
}

function editPost(string|int $id, string $title, string $body): void
{
    $posts = getPosts();
    $file = fopen(__DIR__ . '/../posts.csv', 'w');

    foreach ($posts as $post) {
        if ($post['id'] === $id) {
            fputcsv($file, [
                $post['id'],
                $title,
                $body,
                $post['author'],
            ], escape: '\\');
        } else {
            fputcsv($file, [
                $post['id'],
                $post['title'],
                $post['body'],
                $post['author'],
            ], escape: '\\');
        }
    }

    fclose($file);
}

function deletePost(string|int $id): void
{
    $posts = getPosts();
    $file = fopen(__DIR__ . '/../posts.csv', 'w');

    foreach ($posts as $post) {
        if ($post['id'] === $id) {
            continue;
        }

        fputcsv($file, [
            $post['id'],
            $post['title'],
            $post['body'],
            $post['author'],
        ], escape: '\\');
    }

    fclose($file);
}

/**
 * 引数の記事IDの投稿者を取得する。いなかったら null を返す
 * @param int|string $postId
 * @return null|array
 */
function getAuthor(int|string $postId): ?array
{
    // 記事を取得
    $post = getPost($postId);

    if (is_null($post)) {
        return null;
    }

    $studentNumber = $post['author'];
    $student = getStudent($studentNumber);

    return $student;
}
