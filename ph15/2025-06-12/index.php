<?php

// input from 1st January to 31st December
// also show the day of week
$weekDays = ['月', '火', '水', '木', '金', '土', '日'];
$weekDayIndex = 2;

for ($month = 1; $month <= 12; $month++) {
    for ($day = 1; $day <=31; $day++) {
        if ($weekDayIndex > 6) {
            $weekDayIndex = 0;
        }

        if ($month === 2 && $day > 28) {
            // 一番内側の繰り返しを抜けぬ
            // 次の月にいく
            break;
        }
        if ($day > 30 && ($month === 4 || $month === 6 || $month === 9 || $month === 11)) {
            break;
        }


        $weekDay = $weekDays[$weekDayIndex];
        echo "{$month}月{$day}日 {$weekDay}<br>";
    }
}
