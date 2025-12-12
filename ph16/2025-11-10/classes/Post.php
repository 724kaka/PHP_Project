<?php

require_once __DIR__ . '/../functions/student.php';

class Post
{
    public int $id;
    public string $title;
    /** 本文 */
    public string $body;
    /** 作成した学生の学籍番号 */
    public string $author;
    public string $category;

    /**
     * 記事がログインしている人が書いたかチェックする
     * @return bool
     */
    public function isAuthor(): bool
    {
        // ログインしている学生情報を取得
        $student = auth();
        if (is_null($student)) {
            return false;
        }
        // このインスタンスの作者とログインしている人の
        // 学籍番号が一致するかチェックする
        return $this->author == $student['number'];
    }
}
