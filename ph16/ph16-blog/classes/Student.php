<?php

class Student
{
/** 学籍番号 */
    public string $number = ''; // 設定預設值
    public string $name = '';
    public string $birthday = '';
    public string $address = '';
    public string $password = ''; //
    public int $year = 0;
    public int $tuitionFee = 0; 
    public string $loginToken = '';





    /**
     * 学費を計算する
     * @param bool $isFinalYear 最終学年かどうか
     * @param int $failedSubject 科目留年の数
     * @return int
     */
    public function calcTuitionFee(bool $isFinalYear, int $failedSubject): int
    {
        $fee = 10000 * $this->year;
        if ($isFinalYear) {
            $fee += 5000;
        }
        $fee += 500 * $failedSubject;
        return $fee;
    }
}
