<?php

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/login/registratie/session.php';
require_once __DIR__ . '/classes/classes/classesLike.php';

requireLogin('login/registratie/login.html');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('This page only accepts likes from a form.');
}

$userId = currentUserId();
$videoId = (int)($_POST['Video_id'] ?? 0);

if ($videoId <= 0) {
    die('No video selected.');
}

$videolikes = new Videolikes($conn);
$videolikes->create($userId, $videoId);

header('Location: index.php');
exit;