<?php

function savePost(array $post): void
{
    $file = fopen(__DIR__ . '/../posts.csv', 'a');
    fputcsv($file, [
        getNewId(),
        $post['title'],
        $post['body'],
        $post['author'], // 投稿した人の学籍番号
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
        ];
        $posts[] = $post;
    }
    fclose($file);

    return $posts;
}

function getNewId(): int
{
    $posts = getPosts();
    return count($posts) + 1;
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

/**
 * 引数のIDの記事と投稿者が一致するか確認する
 *
 * @param int|string $id 投稿ID
 * @param string $author 学籍番号
 * @return bool 投稿がその学生のものであればtrue、そうでなければfalse
 */
function isAutour(int|string $id, string $author): bool
{
    $post = getPost($id);
    return $post['author'] === $author;
}

function editPost($postId, $authorNumber, $newData) {
    $posts = getAllPosts();
    $edited = false;
    foreach ($posts as &$post) {
        if ($post['id'] == $postId) {
            if ($post['author'] !== $authorNumber) {
                return false; // 権限なし
            }
            $post = array_merge($post, $newData);
            $edited = true;
            break;
        }
    }
    if ($edited) {
        saveAllPosts($posts);
        return true;
    }
    return false;
}

function deletePost($postId, $authorNumber) {
    $posts = getAllPosts();
    $newPosts = [];
    $deleted = false;
    foreach ($posts as $post) {
        if ($post['id'] == $postId) {
            if ($post['author'] !== $authorNumber) {
                return false; // 権限なし
            }
            $deleted = true;
            continue; // 削除
        }
        $newPosts[] = $post;
    }
    if ($deleted) {
        saveAllPosts($newPosts);
        return true;
    }
    return false;
}

function getAllPosts() {
    $file = __DIR__ . '/../data/posts.csv';
    $posts = [];
    if (!file_exists($file)) return $posts;
    $fp = fopen($file, 'r');
    while ($row = fgetcsv($fp)) {
        $posts[] = [
            'id' => (int)$row[0],
            'author' => $row[1],
            'title' => $row[2],
            'body' => $row[3]
        ];
    }
    fclose($fp);
    return $posts;
}

function saveAllPosts($posts) {
    $file = __DIR__ . '/../data/posts.csv';
    $fp = fopen($file, 'w');
    foreach ($posts as $post) {
        fputcsv($fp, [
            $post['id'],
            $post['author'],
            $post['title'],
            $post['body']
        ]);
    }
    fclose($fp);
}

function getNextPostId() {
    $posts = getAllPosts(); // すべての投稿を取得
    $maxId = 0;
    foreach ($posts as $post) {
        if ($post['id'] > $maxId) {
            $maxId = $post['id'];
        }
    }
    return $maxId + 1;
}
