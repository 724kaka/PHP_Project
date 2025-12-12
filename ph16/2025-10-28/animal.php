<?php

require_once __DIR__ . '/classes/Animal.php';

// インスタンス化（実体化）
// クラスを実際に使えるようにする
$dog = new Animal();
// プロパティに値を入れる
$dog->type = '犬';
$dog->age = 10;
$dog->color = '黒';
// メソッド（関数）を呼び出す
$dog->introduce();
echo '<br>';
// プロパティを参照する
echo $dog->type;
echo $dog->age;
echo $dog->color;

echo '<hr>';

$cat = new Animal();
$cat->type = '猫';
$cat->age = 6;
$cat->color = '白';
$cat->introduce();
