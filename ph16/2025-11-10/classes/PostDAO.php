<?php

require_once __DIR__ . '/Post.php';

class PostDAO
{
    public function get(int $id): ?Post
    {
        $posts = $this->getAll();
        foreach ($posts as $post) {
            if ($post->id === $id) {
                return $post;
            }
        }
        return null;
    }

    /**
     * ブログ記事を全件取得する
     * @return Post[]
     */
    public function getAll(): array
    {
        $posts = [];
        $file = fopen(__DIR__ . '/../posts.csv', 'r');

        while (!feof($file)) {
            $line = fgetcsv($file, escape: '\\');
            if (empty($line)) {
                break;
            }
            $post = new Post();
            $post->id = intval($line[0]);
            $post->title = $line[1];
            $post->body = $line[2];
            $post->author = $line[3];
            $posts[] = $post;
        }
        fclose($file);

        return $posts;
    }

    public function save(Post $post): void
    {
        $file = fopen(__DIR__ . '/../posts.csv', 'a');
        fputcsv($file, [
            $this->getNewId(),
            $post->title,
            $post->body,
            $post->author,
            $post->category,
        ], escape: '\\');
        fclose($file);
    }

    public function getNewId(): int
    {
        $maxId = 0;
        $posts = $this->getAll();
        foreach ($posts as $post) {
            if ($post->id > $maxId) {
                $maxId = $post->id;
            }
        }
        return $maxId + 1;
    }

    public function edit(Post $post): void
    {
        $posts = $this->getAll();
        $file = fopen(__DIR__ . '/../posts.csv', 'w');

        foreach ($posts as $p) {
            if ($post->id === $p->id) {
                fputcsv($file, [
                    $p->id,
                    // タイトルと本文だけ引数の $post インスタンスの
                    // 値にする
                    $post->title,
                    $post->body,
                    $p->author,
                ], escape: '\\');
            } else {
                fputcsv($file, [
                    $p->id,
                    $p->title,
                    $p->body,
                    $p->author,
                ], escape: '\\');
            }
        }
        fclose($file);
    }

    public function delete(int $id): void
    {
    $posts = getPosts();
    $file = fopen(__DIR__ . '/../posts.csv', 'w');

    foreach ($posts as $post) {
        if ($post->id === $id) {
            continue;
        }

        fputcsv($file, [
            $post->id,
            $post->title,
            $post->body,
            $post->author,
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


}
