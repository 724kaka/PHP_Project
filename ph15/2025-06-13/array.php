<?php

//学生の情報
// string 文字列
$name = 'こいずみ';
// int / integer 整数
$age = '18';
$footSize = 27.5;
$address = '東京都';
$favoriteFoods = ['メロン', 'バナナ', 'スイカ'];
// bool / boolean(真僞値) の変数
$isStudent = false; // ✖　僞
$isTeacher = true; // ●　真
$qualification = null; //持ってる資格

$favoriteFoods[] = 'レモン';

echo "名前:{$name}<br>";
echo '好きな食べ物:';
echo implode('/', $favoriteFoods);
echo '<br>';
echo '学生ですか?';
if ($isStudent) {
    echo 'はい';
} else {
    echo 'いいえ';
}
echo '<br>';
echo '先生ですか?';
echo $isTeacher ? 'はい' : 'いいえ';
echo '<br>';
echo '持っている資格';
if (is_null($qualification)) {
    echo 'なし';
} else {
    echo $qualification;
}
echo '<hr>';


// 連想配列
//Key => value書く
$student = [
    'name' => 'こいずみ',
    'age' => 18,
    'footSize' =>27.5,
    'address' => [
        'prefecture' => '東京都',
        'city' => '新宿',
        'building' => 'コクーンタワー',
    ],
    'favoriteFoods' => ['メロン', 'バナナ', 'スイカ'],
    'isStudent' => false,
    'isTeacher' => true,
    'qualification' => null,
];

// 連想配列への追加
$student['class'] = 'WEB学科';

$student['favoriteFoods'][] = 'レモン';

echo '名前:';
echo $student['name'];
echo '<br>';
echo '好きな食べ物:';
echo implode('/', $student['favoriteFoods']);
echo '<br>';
echo '住んでいる都道府県:';
echo $student['address']['prefecture'];
echo '<br>';
echo 'クラス:';
echo $student['class'];
echo '<br>';

foreach ($student as $key => $value) {
    echo $key;
    echo'<br>';
    var_dump($value);
    echo '<hr>';
}

echo'<hr>';

$students = [
    [
        'name' => 'こいずみ',
        'age' => 18,
    ],
        [
        'name' => 'こんどう',
        'age' => 32,
    ],
        [
        'name' => 'まつもと',
        'age' => 27,
    ],
];

for ($i = 0; $i < count($students); $i++) {
    echo $students[$i]['name'];
    echo $students[$i]['age'];
    echo '<br>';
}
