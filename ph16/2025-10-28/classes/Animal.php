<?php

// class はオブジェクト（モノ・事）の設計図
class Animal
{
    // プロパティ（オブジェクトの持ち物）
    public string $type; // 何の動物か
    public int $age; // 何歳か
    public string $color; // 動物の色

    // メソッド（関数）
    public function introduce()
    {
        echo 'こんにちは。';
        // $this は「このインスタンス」という意味
        echo $this->type . 'です。';
        echo $this->age . '歳です。';
        echo $this->color . '色です';
    }
}
