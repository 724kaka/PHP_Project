<?php

require_once __DIR__ . '/Contact.php';

class ContactDAO
{
    public PDO $pdo;

    public function __construct()
    {
        // new すると勝手に呼ばれるメソッド
        $this->pdo = new PDO(
            'mysql:charset=UTF8;dbname=ph16_blog;host=localhost',
            'root',
            'password'
        );
    }

    public function save(Contact $contact): void
    {
        $sql = <<<SQL
            INSERT INTO contacts (name, email, body)
            VALUES (:name, :email, :body)
        SQL;
        $statement = $this->pdo->prepare($sql);
        $statement->execute([
            ':name' => $contact->name,
            ':email' => $contact->email,
            ':body' => $contact->body,
        ]);
    }
}
