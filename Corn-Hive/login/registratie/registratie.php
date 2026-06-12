<?php
require_once __DIR__ . '/../../database.php';
require_once __DIR__ . '/../../classes/classes/classesUser.php';

$user = new Users($conn);
$user->register($_POST['Email'], $_POST['UserPassword']);

?>
