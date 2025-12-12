<?php

function getTuitionFee(int $year, bool $isFinalYear, int $failedSubject): int
{
    $fee = 10000 * $year;

    if ($isFinalYear) {
        $fee += 5000;
    }

    $fee += 500 * $failedSubject;

    return $fee;
}

function saveStudent(array $student): void
{
    // CSVファイルに書き込む
    // append（追記）モードでファイルを開く
    $file = fopen(__DIR__ . '/../students.csv', 'a');
    // \nは改行コード。特殊な文字なので「"」で囲う
    // fwrite($file, "{$studentNumber},{$password}\n");
    fputcsv($file, [
        $student['number'], // 学籍番号
        password_hash($student['password'], PASSWORD_DEFAULT), // パスワード
        $student['tuitionFee'], // 学費
        $student['year'], // 学年
        generateLoginToken(), // ログイントークン
    ], escape: '\\');
    fclose($file);
}

/**
 * CSVから学生情報を全件取得する
 * @return array 学生情報
 */
function getStudents(): array
{
    $students = [];
    // 読み込み(read) モードでファイル開く
    $file = fopen(__DIR__ . '/../students.csv', 'r');

    while (!feof($file)) {
        $line = fgetcsv($file, escape: '\\');
        if (empty($line)) {
            break;
        }
        $student = [
            'number' => $line[0],
            'password' => $line[1],
            'tuitionFee' => $line[2],
            'year' => $line[3],
            'loginToken' => $line[4],
        ];

        $students[] = $student;
    }

    fclose($file);
    return $students;
}

/**
 * 引数の学籍番号と、パスワードに一致する
 * 学生データを連想配列で返す。
 * 一致しない場合は null を返す
 *
 * @param string $studentNumber 学籍番号
 * @param string $password パスワード
 * @return null|array 一致したら学生情報の連想配列、一致しない場合はnull
 */
function login(string $studentNumber, string $password): ?array
{
    $students = getStudents();

    foreach ($students as $student) {
        if ($student['number'] === $studentNumber && password_verify($password, $student['password'])) {
            return $student;
        }
    }

    return null;
}

/**
 * 学籍番号から学生情報を取得する
 * @param string $studentNumber 学籍番号
 * @return null|array 学生情報 一致しない場合はnull
 */
function getStudent(string $studentNumber): ?array
{
    $students = getStudents();

    foreach ($students as $student) {
        if ($student['number'] === $studentNumber) {
            return $student;
        }
    }

    return null;
}

/**
 * 引数の学籍番号の学生の、学年と学費を更新する
 * @param string $studentNumber
 * @param int $year
 * @param int $tuitionFee
 * @return void
 */
function editStudent(string $studentNumber, int $year, int $tuitionFee): void
{
    $students = getStudents();
    // 書き込み (write) モードでファイルを開く
    $file = fopen(__DIR__ . '/../students.csv', 'w');

    foreach ($students as $student) {
        if ($student['number'] === $studentNumber) {
            // 学生の情報を更新
            fputcsv($file, [
                $student['number'],
                $student['password'],
                $tuitionFee, // 引数で渡された学費
                $year, // 引数で渡された学年
                $student['loginToken'],
            ], escape: '\\');
        } else {
            // 更新せずにそのまま書き込み
            fputcsv($file, [
                $student['number'],
                $student['password'],
                $student['tuitionFee'],
                $student['year'],
                $student['loginToken'],
            ], escape: '\\');
        }
    }

    fclose($file);
}

/**
 * ランダムな文字列を返す
 * @return string
 */
function generateLoginToken(): string
{
    // バイト文字列を取得する
    $bytes = random_bytes(16);
    // 16進数に変換する
    $hex = bin2hex($bytes);

    return $hex;
}

/**
 * ログイントークンから学生情報を取得する
 * @param string $loginToken
 * @return null|array
 */
function getStudentByLoginToken(string $loginToken): ?array
{
    $students = getStudents();

    foreach ($students as $student) {
        if ($loginToken === $student['loginToken']) {
            return $student;
        }
    }

    return null;
}

function auth(): ?array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $studentNumber = $_SESSION['studentNumber'] ?? null;
    $student = null;

    if (!is_null($studentNumber)) {
        // セッションにstudentNumberがある場合
        $student = getStudent($studentNumber);
    } else {
        // セッションがない場合はcookieを使う
        $loginToken = $_COOKIE['loginToken'] ?? null;

        if (is_null($loginToken)) {
            return null;
        }

        $student = getStudentByLoginToken($loginToken);

        if (is_null($student)) {
            return null;
        }

        $studentNumber = $student['number'];
        $_SESSION['studentNumber'] = $studentNumber;
    }

    return $student;
}
