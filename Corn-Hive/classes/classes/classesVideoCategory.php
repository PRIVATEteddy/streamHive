<?php

class VideoCategory {
    private mysqli $conn;

    public function __construct(mysqli $conn) {
        $this->conn = $conn;
    }

    public function getAll(): mysqli_result {
        return $this->conn->query(
            "SELECT * FROM categories ORDER BY Name ASC"
        );
    }

    public function create(int $videoId, int $categoryId): bool {
        $stmt = $this->conn->prepare(
            "INSERT INTO videocategory (Video_id, Category_id)
             VALUES (?, ?)"
        );

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ii", $videoId, $categoryId);
        return $stmt->execute();
    }
}
?>
