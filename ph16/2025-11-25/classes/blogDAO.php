<?php

require_once __DIR__ . '/../classes/Blog.php';

$id = $_GET['id'];
$blogDAO = new BlogDAO();
$blog = $blogDAO->get(id: $id);

