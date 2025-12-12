<?php

// 学費を計算する関数を作成
// 引数や返り値の型を指定する
// int 整数 / float 浮動小数点 / bool 真偽値 / string 文字列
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
        $student['number'],
        $student['password'],
        $student['tuitionFee'],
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
    $filePath = __DIR__ . '/../students.csv';

    // ファイルが存在しない場合は処理を中断
    if (!file_exists($filePath)) {
        return [];
    }

    // 読み込み(read) モードでファイル開く
    $file = fopen($filePath, 'r');

    if ($file === false) {
        return [];
    }

    // 【修正箇所】より安全なループ方法に変更しました。
    // fgetcsvがfalseを返す（ファイルの終端に達する）までループします。
    while (($line = fgetcsv($file, escape: '\\')) !== false) {
        // 行のデータが3列未満の場合（空行や不正なデータ）は、その行をスキップします。
        if (count($line) < 3) {
            continue;
        }

        $student = [
            'number' => $line[0],
            'password' => $line[1],
            'tuitionFee' => $line[2],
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
 * @return null|array ログイン成功した学生情報、失敗したらnull
 */
function login(string $studentNumber, string $password): ?array
{
    // 全ての学生情報を取得
    $students = getStudents();

    // 学生情報の中から一致するデータを探す
    foreach ($students as $student) {
        if ($student['number'] === $studentNumber && $student['password'] === $password) {
            // 一致したら、その学生の情報を返す
            return $student;
        }
    }

    // 一致するデータがなければ null を返す
    return null;
}




//$students = getStudents();
//var_dump($students);
//echo '<br>';
//$loginResult = login('10000', 'hogehoge');
//var_dump($loginResult);
