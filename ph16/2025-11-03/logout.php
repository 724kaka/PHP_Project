<?php

session_start();

unset($_SESSION['studentNumber']);
setcookie('studentNumber', '', time() - 1, '/');

header('Location: ./login.php');
exit;
