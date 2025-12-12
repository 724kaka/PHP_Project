<?php

$seats = [
    ['', '森田', '永島', '', 'バドジャル', '武井', '倉田'],
    ['ソロクキンキン', 'チョンチルン', '青木', '', 'チャンケイウ', '杉本', 'リコウネン'],
    ['高橋', 'ブイカンチハン', 'ゴトウニ', '', 'リベーコン', 'ロセツセイ', 'チョウセイゲツ'],
    ['パクジョンビン', '足立', '渡辺', '', 'リプイカ', 'ショウシンオウ', '益田'],
    ['', 'コウカキ', 'トウウキ', '', '鶴田', '野原', '小保方'],
];

// 自分を出力する
echo $seats[3][4];
echo '<hr>';

// row 行
for ($row = 0; $row < count($seats); $row++) {
    //col = column
    for ($col = 0; $col < count($seats[$row]); $col++) {
        echo $seats[$row][$col];
    }
    echo '<br>';
}

echo '<hr>';

?>
<html>
    <head>
        <style>
            td{
                border: 1px solid #ccc;
                padding: 10px;
                width: 200px;
                text-align: center;
            }
            .my-seat {
                background: #F3B8EF;
            }
            </style>
    </head>
        <body>
            <table>
                <?php for ($row = 0; $row < count($seats); $row++): ?>
                    <tr>
                        <?php for ($col = 0; $col < count($seats[$row]); $col++): ?>
                        <td
                        class="
                            <?php if ($row === 3 && $col === 4) : ?>
                                my-seat
                            <?php endif ?>
                            "
                        >
                            <?= $seats[$row][$col] ?>
                        </td>
                        <?php endfor ?>
                    </tr>
                <?php endfor ?>
            </table>
        </body>
</html>
