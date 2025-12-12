<?php

// 出席番号と名前の連想配列
$students = [
    '15' => 'こんどう',
    '18' => 'さとう',
    '25' => 'たなか',
];

echo $students['25'];
echo '<hr>';

foreach ($students as $student) {
    echo $student;
    echo '<br>';
};
echo '<hr>';

foreach ($students as $key => $value) {
    echo"出席番号: {$key} {$value}さん";
    echo '<br>';
};
echo '<hr>';

foreach ($students as $number => $name) {
    echo"出席番号: {$number} {$name}さん";
    echo '<br>';
};
echo '<hr>';

$students2 = [
    'こんどう',
    'さとう',
    'たなか',
];

// foreach の $key は index にかるよ
foreach ($students2 as $key => $value) {
    echo $key;
    echo $value;
    echo '<br>';
}

echo '<hr>';


$students3 = [
    [
        'number' => 15,
        'name' => 'こんどう',
    ],
    [
        'number' => 18,
        'name' => 'さとう',
    ],
];

foreach ($students3 as $student) {
    echo "出席番号: {$student['number']}";
    echo $student['name'];
    echo '<br>';
}
echo '<hr>';

// 商品IDが　Key で、商品情報の連想配列の配列
$products = [
    '0001' => [
        'name' => 'えんぴつ',
        'price' => 100,
    ],
    '0002' => [
        'name' => 'けしごむ',
        'price' => 150,
    ],
];

foreach ($products as $productID => $product) {
    echo "商品ID: {$productID}<br>";
    echo "{$product['name']} {$product['price']}円<br>";
};
