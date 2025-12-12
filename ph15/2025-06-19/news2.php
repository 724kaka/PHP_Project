<?php

$news = [
    'title' => 'フォア―ゼットとの産学連携で 2024年度後期「サイバーセキュリティ」授業を実施',
    'createdAt' => '2024.10.16',
    'image' => 'https://nkz-prd.imagewave.pictures/XTCcakTQsU8wvXLbrC9p2F?width=1080',
    'body' =>'株式会社フォア―ゼット（本社：東京都千代田区、代表取締役：田中 悠斗、以下「Fore-Z」）との産学連携で、2024年度後期のサイバーセキュリティおよびITに関する授業を実施いたします。',
    'tags' => [
        [
            'name' => 'IT/WEB/AI',
            'slug' => 'it_web_ai',
        ],
        [
            'name' => 'デザイン',
            'slug' => 'design',
        ],
    ],
];

?>
<html>
    <body>
        <h1><?= $news['title'] ?></h1>
        <div>
            <img src="<?= $news['image'] ?>">
        </div>
        <div>
            <?= $news['body'] ?>
        </div>
        <div>
            <?php foreach ($news['tags'] as $tag): ?>
                <a href="./topics?tags=<?= $tag['slug'] ?>">
                    <?= $tag['name'] ?>
                </a>
                <?php endforeach ?>
    </body>
</html>
