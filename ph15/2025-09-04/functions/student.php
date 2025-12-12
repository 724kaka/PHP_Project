<?php

// 学費を計算する関数を作成
// 引数や返り値の型を指定する
// int 整数 / float 浮動小数点 / bool 真偽値 / string 文字列
function getTuitionFee(int $year, $isFinalYear, $failedSubject): int
{
    $fee = 10000 * $year;

    if ($isFinalYear) {
        $fee += 5000;
    }

     $fee += 500 * $failedSubject;

    return $fee;
}

// 関数を呼び出す
// boolean 真偽値: true 真 ◯ / false 偽 ✕
// $year = 2; // 2年生
// $finalYear = 2; // 2年制
// // ↓比較した結果がbooleanになる
// $isFinalYear = $year === $finalYear;
// $failedSubject = 0;

// $tuitionFee = getTuitionFee($year, $isFinalYear, $failedSubject);

// echo $tuitionFee;
// echo '<br>';
// echo '税込み';
// echo $tuitionFee * 1.1;

function saveStudent(array $student): void
{
    // CSVファイルに書き込む
    // append（追記）モードでファイルを開く
    $file = fopen('./students.csv', 'a');
    // \nは改行コード。特殊な文字なので「"」で囲う
    // fwrite($file, "{$studentNumber},{$password}\n");
    fputcsv($file, [
        $student['number'],
        $student['password'],
        $student['tuitionFee'],
    ], escape: '\\');
    fclose($file);
}


