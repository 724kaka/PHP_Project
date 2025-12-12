<?php

function savePost(array $post): void
{
    $file = fopen(__DIR__ . '/../posts.csv', 'a');
    fputcsv($file, [
        getNewId(),
        $post['title'],
        $post['body']
    ], escape: '\\');
    fclose($file);
}

function getPosts(): array
{
    $posts = [];
    $file = fopen(__DIR__ . '/../posts.csv', 'r');

    while (!feof($file)) {
        $line = fgetcsv($file, escape: '\\');
        if (empty($line)) {
            break;
        }
        $post = [
            'id' => $line[0],
            'title' => $line[1],
            'body' => $line[2],
        ];
        $posts[] = $post;
    }
    fclose($file);

    return $posts;
}

function getNewId(): int
{
    $posts = getPosts();
    return count($posts) + 1;
}

function getPost(int|string $id): ?array
{
      $posts = getPosts();
    foreach ($posts as $post) {
         if (intval($post['id']) === intval($id)) {
            return $post;
        }
    }

    return null;
}   
