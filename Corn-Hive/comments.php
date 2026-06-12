<?php

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/login/registratie/session.php';
require_once __DIR__ . '/classes/classes/Comment.php';

requireLogin('login/registratie/login.html');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('This page only accepts comments from a form.');
}

$userId = currentUserId();
$videoId = (int)($_POST['Video_id'] ?? 0);
$content = $_POST['Content'] ?? '';

if ($videoId <= 0) {
    die('No video selected.');
}

$comment = new Comment($conn);

if ($comment->create($userId, $videoId, $content)) {
    header('Location: index.php');
    exit;
} else {
    echo 'Comment could not be added.';
}

?>
