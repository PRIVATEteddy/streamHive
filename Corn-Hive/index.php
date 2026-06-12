<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/classes/classes/classesUploader.php';
require_once __DIR__ . '/classes/classes/Comment.php';
require_once __DIR__ . '/classes/classes/classesLike.php';
require_once __DIR__ . '/classes/classes/classesCommentLikes.php';
require_once __DIR__ . '/classes/classes/classesVideoCategory.php';

$categoryId = (int)($_GET['category_id'] ?? 0);
$videoModel = new Video($conn);
$videos = $videoModel->getAll($categoryId);
$commentModel = new Comment($conn);
$videoLikeModel = new Videolikes($conn);
$commentLikeModel = new Commentlikes($conn);
$categoryModel = new VideoCategory($conn);
$categories = $categoryModel->getAll();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corn Hive</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <nav>
            <strong>Corn Hive</strong>
            <span>
                <a href="upload/upload.html">Upload</a>
                <a href="login/registratie/login.html">Login</a>
                <a href="login/registratie/registratie.html">Registreren</a>
            </span>
        </nav>
    </header>

    <main>
        <h1>Videos</h1>

        <form class="filter-form" method="get">
            <select name="category_id">
                <option value="0">Alle categorieen</option>
                <?php while ($category = $categories->fetch_assoc()): ?>
                    <option value="<?= $category['Id'] ?>" <?= $categoryId === (int)$category['Id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['Name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Sorteer</button>
        </form>

        <?php if ($videos && $videos->num_rows > 0): ?>
        <?php while ($video = $videos->fetch_assoc()): ?>
            <div class="card">
                <h2><?= htmlspecialchars($video['Title']) ?></h2>
                <p class="meta">
                    Categorie: <?= htmlspecialchars($video['CategoryName'] ?? 'Geen categorie') ?>
                </p>

                <video controls>
                    <source src="upload/uploads/<?= htmlspecialchars($video['Filename']) ?>" type="video/mp4">
                    Your browser does not support HTML video.
                </video>

                <p class="meta">
                    Likes: <?= $videoLikeModel->countByVideo((int)$video['Id']) ?>
                </p>

                <form action="likes.php" method="post">
                    <input type="hidden" name="Video_id" value="<?= $video['Id'] ?>">
                    <button type="submit">Like</button>
                </form>

                <form action="comments.php" method="post">
                    <input type="hidden" name="Video_id" value="<?= $video['Id'] ?>">
                    <input type="text" name="Content" placeholder="Add a comment" required>
                    <button type="submit">Comment</button>
                </form>

                <h3>Comments</h3>
                <?php $comments = $commentModel->getByVideo((int)$video['Id']); ?>
                <?php if ($comments && $comments->num_rows > 0): ?>
                    <?php while ($comment = $comments->fetch_assoc()): ?>
                        <div class="comment">
                            <strong><?= htmlspecialchars($comment['Email']) ?></strong>
                            <p><?= htmlspecialchars($comment['Content']) ?></p>
                            <p class="meta">
                                Likes: <?= $commentLikeModel->countByComment((int)$comment['Id']) ?>
                            </p>

                            <form action="commentLikes.php" method="post">
                                <input type="hidden" name="Comment_id" value="<?= $comment['Id'] ?>">
                                <button type="submit">Like comment</button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Nog geen comments.</p>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
        <?php else: ?>
            <p>Geen videos gevonden.</p>
        <?php endif; ?>
    </main>
</body>
</html>
