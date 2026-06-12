<?php

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/login/registratie/session.php';
require_once __DIR__ . '/classes/classes/classesCommentLikes.php';

requireLogin('login/registratie/login.html');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('This page only accepts likes from a form.');
}

$userId = currentUserId();
$commentId = (int)($_POST['Comment_id'] ?? 0);

if ($commentId <= 0) {
    die('No comment selected.');
}

$commentlikes = new Commentlikes($conn);
$commentlikes->create($userId, $commentId);

header('Location: index.php');
exit;