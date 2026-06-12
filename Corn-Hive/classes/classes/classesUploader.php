<?php

class Video {
    private mysqli $conn;

    public function __construct(mysqli $conn) {
        $this->conn = $conn;
    }

    public function upload(
        int $userId,
        string $title,
        string $description,
        array $file,
        string $uploadDir = __DIR__ . '/../../../upload/uploads/'
    ): int|false {
        $fileName = time() . "_" . basename($file['name']);
        $targetPath = rtrim($uploadDir, '/\\') . DIRECTORY_SEPARATOR . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            return false;
        }

        $stmt = $this->conn->prepare(
            "INSERT INTO videos (User_id, Title, Description, Filename, VideoViews, Created_at)
             VALUES (?, ?, ?, ?, 0, NOW())"
        );

        $stmt->bind_param("isss", $userId, $title, $description, $fileName);

        if (!$stmt->execute()) {
            return false;
        }

        return $this->conn->insert_id;
    }

    public function getAll(int $categoryId = 0): mysqli_result|false {
        if ($categoryId > 0) {
            $stmt = $this->conn->prepare(
                "SELECT videos.*, users.Email, video_categories.CategoryName
                 FROM videos
                 JOIN users ON videos.User_id = users.Id
                 LEFT JOIN (
                     SELECT videocategory.Video_id,
                            GROUP_CONCAT(categories.Name ORDER BY categories.Name SEPARATOR ', ') AS CategoryName,
                            MIN(categories.Name) AS SortCategory
                     FROM videocategory
                     JOIN categories ON categories.Id = videocategory.Category_id
                     GROUP BY videocategory.Video_id
                 ) AS video_categories ON video_categories.Video_id = videos.Id
                 WHERE EXISTS (
                     SELECT 1
                     FROM videocategory
                     WHERE videocategory.Video_id = videos.Id
                     AND videocategory.Category_id = ?
                 )
                 ORDER BY video_categories.SortCategory ASC, videos.Created_at DESC"
            );

            $stmt->bind_param("i", $categoryId);
            $stmt->execute();

            return $stmt->get_result();
        }

        return $this->conn->query(
            "SELECT videos.*, users.Email, video_categories.CategoryName
             FROM videos
             JOIN users ON videos.User_id = users.Id
             LEFT JOIN (
                 SELECT videocategory.Video_id,
                        GROUP_CONCAT(categories.Name ORDER BY categories.Name SEPARATOR ', ') AS CategoryName,
                        MIN(categories.Name) AS SortCategory
                 FROM videocategory
                 JOIN categories ON categories.Id = videocategory.Category_id
                 GROUP BY videocategory.Video_id
             ) AS video_categories ON video_categories.Video_id = videos.Id
             ORDER BY video_categories.SortCategory IS NULL, video_categories.SortCategory ASC, videos.Created_at DESC"
        );
    }
}
