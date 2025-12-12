<?php

require_once __DIR__ . '/Post.php';

class PostDAO
{
    public PDO $pdo;

    public function __construct()
    {
        $this->pdo = new PDO(
            'mysql:charset=UTF8;dbname=ph16_blog;host=localhost',
            'root',
            'password'
        );
    }

    /**
     * @return Post[]
     */
    public function getAll(): array
    {
        $posts = [];

        $sql = <<<SQL
            SELECT * FROM posts
            ORDER BY id DESC
        SQL;

        $statement = $this->pdo->prepare($sql);
        $statement->execute();

        foreach ($statement as $row) {
            $post = new Post();
            $post->id = $row['id'];
            $post->title = $row['title'];
            $post->body = $row['body'];
            $post->category = $row['category'] ?? '未分類';
            $post->createdAt = $row['created_at'] ?? '';
            $post->studentNumber = $row['student_number'] ?? '';
            $posts[] = $post;
        }

        return $posts;
    }

    public function get(int $id): ?Post
    {
        $statement = $this->pdo->prepare('SELECT * FROM posts WHERE id = :id');
        $statement->execute([
            ':id' => $id,
        ]);

        $row = $statement->fetch();

        $post = new Post();
        $post->id = $row['id'];
        $post->title = $row['title'];
        $post->body = $row['body'];
        $post->category = $row['category'] ?? '未分類';
        $post->createdAt = $row['created_at'] ?? '';
        $post->studentNumber = $row['student_number'] ?? ''; // <-- 確保這一行存在

        return $post;
    }

    public function save(Post $post, string $studentNumber): void
    {

    $sql = <<<SQL
    INSERT INTO posts (title, body, category, student_number)
    VALUES (:title, :body, :category, :student_number)
    SQL;
    $statement = $this->pdo->prepare($sql);
    $statement->execute([
        ':title' => $post->title,
        ':body' => $post->body,
        ':category' => $post->category,
        ':student_number' => $studentNumber,
        ]);
    }

    /**
     * @return Post[]
     */
    public function search(string $query): array
    {
        $posts = [];
        $sql = <<<SQL
            SELECT * FROM posts
            WHERE title LIKE :title OR body LIKE :body
        SQL;
        $statement = $this->pdo->prepare($sql);
        $statement->execute([
            ':title' => "%{$query}%",
            ':body' => "%{$query}%",
        ]);
        foreach ($statement as $row) {
            $post = new Post();
            $post->id = $row['id'];
            $post->title = $row['title'];
            $post->body = $row['body'];
            $posts[] = $post;
        }
        return $posts;
    }

    public function update(Post $post): void
{
    $sql = <<<SQL
        UPDATE posts
        SET title = :title, body = :body, category = :category
        WHERE id = :id
    SQL;

    $statement = $this->pdo->prepare($sql);
    $statement->execute([
        ':title' => $post->title,
        ':body' => $post->body,
        ':category' => $post->category,
        ':id' => $post->id,
    ]);
}

public function delete(int $id): void
{
    $sql = 'DELETE FROM posts WHERE id = :id';
    $statement = $this->pdo->prepare($sql);
    $statement->execute([':id' => $id]);
}

}
