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

    public function edit()
    {
        //
    }

    public function delete()
    {
        //
    }
}
