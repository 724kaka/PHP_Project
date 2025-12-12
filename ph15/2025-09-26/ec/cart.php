<?php
$jsonString = $_COOKIE['cart'];

$cart = json_decode($jsonString, true);

var_dump($cart);
