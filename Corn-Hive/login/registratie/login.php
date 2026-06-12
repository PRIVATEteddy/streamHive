<?php
require_once __DIR__ . '/../../database.php';
require_once __DIR__ . '/../../classes/classes/classesUser.php';
require_once __DIR__ . '/session.php';


startUserSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$email = $_POST["Email"];
$password = $_POST["UserPassword"];

$user = new Users($conn);
$loggedInUser = $user->login($email, $password);

if ($loggedInUser) {
    loginUser($loggedInUser);
    header('Location: ../../index.php');
    exit;
} else {
    echo 'Wrong email or password.';
}

?>
