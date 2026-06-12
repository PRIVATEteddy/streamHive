<?php



require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../classes/classes/classesUploader.php';
require_once __DIR__ . '/../classes/classes/classesVideoCategory.php';
require_once __DIR__ . '/../login/registratie/session.php';

requireLogin('../login/registratie/login.html');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: upload.html');
    exit;
}

if (empty($_POST) && empty($_FILES)) {
    die('file too big' );
}

if (!isset($_FILES['video'])) {
    die('No video file was uploaded.');
}

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$categoryId = (int)($_POST['category_id'] ?? 0);

if ($title === '') {
    die('Title is required.');
}

if ($categoryId <= 0) {
    die('Category is required.');
}

$userId = currentUserId();

$video = new Video($conn);
$videoCategory = new VideoCategory($conn);

$videoId = $video->upload($userId, $title, $description, $_FILES['video'], __DIR__ . '/uploads');
$uploaded = $videoId && $videoCategory->create($videoId, $categoryId);

if ($uploaded) {
    echo 'Video uploaded successfully.';
} else {
    echo 'Upload failed: ';
}

?>
