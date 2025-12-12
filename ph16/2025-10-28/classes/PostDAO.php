<?php

// ブログ記事をCSVから読み書きするクラス
// DAO: Data Access Object
class PostDAO
{
    public function getPost(int $id): Post
    {
        // CSVから記事を読み込む
        $post = new Post();
        $post->id = $id;
        $post->title = 'タイトル';
        $post->body = '本文';
        $post->author = 'THS12345';

        return $post;
    }

    public function save(Post $post)
    {
        // CSVに記事を書き込む処理
        echo $post->title;
        echo '記事を保存しました。';
    }
}
