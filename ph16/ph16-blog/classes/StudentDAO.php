<?php

require_once __DIR__ . '/Student.php';
require_once __DIR__ . '/Auth.php';

class StudentDAO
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
     * 新しい学生情報をDBに保存する (登録処理)
     */
    public function save(Student $student): void
    {
        $auth = new Auth();

        // 【修正點】：INSERT文にname, age, addressを追加
        $sql = <<<SQL
            INSERT INTO students (number, password, tuition_fee, year, login_token, name, birthday, address)
            VALUES (:number, :password, :tuition_fee, :year, :login_token, :name, :birthday, :address)
        SQL;

        $statement = $this->pdo->prepare($sql);
$statement->execute([
            ':number' => $student->number,
            ':password' => password_hash($student->password, PASSWORD_DEFAULT), // 再 password
            ':tuition_fee' => $student->tuitionFee,
            ':year' => $student->year,
            ':login_token' => $auth->generateLoginToken(),
            ':name' => $student->name,
            ':birthday' => $student->birthday,
            ':address' => $student->address, 
        ]);
    }

    /**
     * 学生全員を取得する
     * @return Student[]
     */
    public function getAll(): array
    {
        $students = [];

        $sql = <<<SQL
            SELECT * FROM students
        SQL;

        $statement = $this->pdo->prepare($sql);
        $statement->execute();

        foreach ($statement as $row) {
            $student = new Student();
            $student->name = $row['name'] ?? '';
            $student->birthday = $row['birthday'] ?? ''; // ここを修正
            $student->address = $row['address'] ?? '';
            $student->number = $row['number'];
            $student->password = $row['password'];
            $student->tuitionFee = intval($row['tuition_fee']);
            $student->year = intval($row['year']);
            $student->loginToken = $row['login_token'];

            $students[] = $student;
        }

        return $students;
    }

    /**
     * 学籍番号から学生を取得する
     */
    public function getByNumber(string $number): ?Student
    {
        $sql = <<<SQL
            SELECT * FROM students WHERE number = :number
        SQL;
        $statement = $this->pdo->prepare($sql);
        $statement->execute([':number' => $number]);
        $row = $statement->fetch();

        if ($row === false) {
            return null;
        }

        $student = new Student();
        $student->name = $row['name'] ?? '';
        $student->birthday = $row['birthday'] ?? ''; // ここを修正
        $student->address = $row['address'] ?? '';
        $student->number = $row['number'];
        $student->password = $row['password'];
        $student->tuitionFee = intval($row['tuition_fee']);
        $student->year = intval($row['year']);
        $student->loginToken = $row['login_token'];

        return $student;
    }

    public function getByLoginToken(string $loginToken): ?Student
    {
        $sql = <<<SQL
            SELECT * FROM students WHERE login_token = :login_token
        SQL;
        $statement = $this->pdo->prepare($sql);
        $statement->execute([':login_token' => $loginToken]);
        $row = $statement->fetch();

        if ($row === false) {
            return null;
        }

        $student = new Student();
        $student->name = $row['name'] ?? '';
        $student->birthday = $row['birthday'] ?? ''; // ここを修正
        $student->address = $row['address'] ?? '';
        $student->number = $row['number'];
        $student->password = $row['password'];
        $student->tuitionFee = intval($row['tuition_fee']);
        $student->year = intval($row['year']);
        $student->loginToken = $row['login_token'];


        return $student;
    }

    /**
     * 学生情報を更新する (編集処理)
     */
    public function update(Student $student): void
    {
        $sql = <<<SQL
            UPDATE students
            SET year = :year, tuition_fee = :tuitionFee, name = :name, birthday = :birthday, address = :address
        WHERE number = :number
        SQL;
        $statement = $this->pdo->prepare($sql);
        $statement->execute(params: [
                        // 【新規】：新しい欄位のバインド
            ':name' => $student->name,
            ':birthday' => $student->birthday,
            ':address' => $student->address,
            ':number' => $student->number,
            ':year' => $student->year,
            ':tuitionFee' => $student->tuitionFee,

        ]);
    }
}
