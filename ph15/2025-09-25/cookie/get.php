<?php

// クッキーの取得
if (isset($_COOKIE['sample'])) {
    $sampleCookie = $_COOKIE['sample'] ;
    echo $sampleCookie;
} else {
    echo 'クッキーはありません';
}

echo '<hr>';

$sampleCookie = $_COOKIE['sample'] ?? null;

if (empty($sampleCookie)) {
    echo 'クッキーはありません';
    exit;
}

echo $sampleCookie;
