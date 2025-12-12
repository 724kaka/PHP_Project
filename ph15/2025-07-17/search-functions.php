<?php

function getFruits(): array
{
    $file = fopen('fruits.csv', 'r');
    while (!feof($file)) {
        $line = fgets($file);
        // 空行があったら繰り返しを終了
        if (empty($line)) {
            break;
        }
        $fruits[] = $line;
    }
    fclose($file);

    return $fruits;
}

function searchFruits(string $search): array
{
    $fruits = getFruits();

    // 検索キーワードにあてはまったフルーツ
        $result = [];

        foreach ($fruits as $fruit) {
        // 第一引数の文字列に、
        // 第二引数の文字列が含まれるかチェック
            if (str_contains($fruit, $search)) {
                $result[] = $fruit;
            }
        }

    return $result;
}
