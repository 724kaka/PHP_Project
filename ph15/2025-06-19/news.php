<?php


// hal東京ニュースページを再現したい
// TODO:連想配列の中身を考えよう
$newsList = [
    [
        'category' => '学校行事',
        'createdAt' => '2025.2.14',
        'title' => '「ホロごえっ！」白上フブキさん...',
        'image' => 'https://nkz-prd.imagewave.pictures/XnMVuEhacMgb6m9CfWKYQh?width=1080',
        'tags' => ['IT','design']
    ],
    [
        'category' => '就職',
        'createdAt' => '2024.12.5',
        'title' => '【卒業生特集】アーマード・コア...',
        'image' => 'https://nkz-prd.imagewave.pictures/XUn5rD94waBq85xXJTJfjM?width=1080',
        'tags' => ['game']
    ],
];

?>
<html>
    <head>
        <style>
        .it {
            background: greenyellow;
        }
        </style>
    </head>
    <body>
        <h1>HAL東京ニュース</h1>
        <?php foreach ($newsList as $news): ?>
            <!-- implode は配列をセパレーターで結合する -->
             <div class="<?= implode(' ', $news['tags']) ?>">
                <h2><?= $news['title'] ?></h2>
                <img src="<?= $news['image'] ?>" width="300px">
        </div>
        <?php endforeach ?>
    </body>

