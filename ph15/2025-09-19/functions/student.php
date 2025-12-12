<?php

/**
 * 学費を計算する関数
 * @param int $year 学年
 * @param bool $isFinalYear 最終学年か
 * @param int $failedSubject 留年した科目数
 * @return int 計算後の学費
 */
function getTuitionFee(int $year, bool $isFinalYear, int $failedSubject): int
{
    $fee = 10000 * $year;
    if ($isFinalYear) {
        $fee += 5000;
    }
    $fee += 500 * $failedSubject;
    return $fee;
}

/**
 * 学生情報をCSVに保存する
 * @param array $student 保存する学生情報
 * @return void
 */
function saveStudent(array $student): void
{
    $file = fopen(__DIR__ . '/../students.csv', 'a');
    fputcsv($file, $student, escape: '\\');
    fclose($file);
}

/**
 * CSVから全ての学生情報を取得する
 * @return array 全ての学生情報
 */
function getStudents(): array
{
    $students = [];
    $filePath = __DIR__ . '/../students.csv';

    if (!file_exists($filePath)) {
        return [];
    }

    $file = fopen($filePath, 'r');
    if ($file === false) {
        return [];
    }

    while (($line = fgetcsv($file, escape: '\\')) !== false) {
        // 【修正箇所】カラム数が8未満の行（古いデータや不正なデータ）はスキップします
        if (count($line) < 8) {
            continue;
        }

        $student = [
            'number' => $line[0],
            'name' => $line[1],
            'email' => $line[2],
            'password' => $line[3],
            'year' => $line[4],
            'isFinalYear' => $line[5],
            'failedSubjects' => $line[6],
            'tuitionFee' => $line[7],
        ];
        $students[] = $student;
    }

    fclose($file);
    return $students;
}

/**
 * ログイン処理を行う
 * @param string $studentNumber 学籍番号
 * @param string $password パスワード
 * @return null|array ログイン成功した学生情報、失敗したらnull
 */
function login(string $studentNumber, string $password): ?array
{
    $students = getStudents();
    foreach ($students as $student) {
        // 学籍番号が一致し、かつパスワードがハッシュと一致するかを検証
        if ($student['number'] === $studentNumber && password_verify($password, $student['password'])) {
            return $student;
        }
    }
    return null;
}

/**
 * 学生情報を更新する
 * @param array $updatedStudent 更新後の学生情報
 * @return bool 更新が成功したかどうか
 */
function updateStudent(array $updatedStudent): bool
{
    $students = getStudents();
    $isUpdated = false;

    // 更新対象の学生を探して情報を入れ替える
    foreach ($students as $key => $student) {
        if ($student['number'] === $updatedStudent['number']) {
            $students[$key] = $updatedStudent;
            $isUpdated = true;
            break;
        }
    }

    if ($isUpdated) {
        $file = fopen(__DIR__ . '/../students.csv', 'w'); // 'w'モードでファイルを開き、中身を空にする
        foreach ($students as $student) {
            fputcsv($file, $student, escape: '\\');
        }
        fclose($file);
    }

    return $isUpdated;
}

