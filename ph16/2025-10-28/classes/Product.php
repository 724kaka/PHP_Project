<?php

require_once __DIR__ . '/Category.php';

class Product
{
    // プロパティ
    public int $id; // 商品ID
    public string $name; // 商品名
    public int $price; // 値段
    public string $size; // サイズ
    public int $stock; // 在庫数
    public Category $category; // カテゴリ

    // メソッド
    // 在庫数に応じて表示したいテキストを変える
    public function getStockText(): string
    {
        if ($this->stock > 5) {
            return '在庫あり';
        }
        if ($this->stock <= 5 && $this->stock > 0) {
            return '残りわずか';
        }

        return '売り切れ';
    }

    // 商品の値段やサイズによって配送料を変える
    public function getShippingFee(): int
    {
        if ($this->price >= 5000) {
            return 0;
        }
        if ($this->size == 'L') {
            return 1000;
        }

        return 500;
    }
}
