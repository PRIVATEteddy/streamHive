<?php

class Comment {
    private mysqli $conn;

    public function __construct(mysqli $conn) {
        $this->conn = $conn;
    }


    public function create(int $userId, int $videoId, string $content): bool {
        $content = trim($content);

        if($content === "") {
            return false;
        }

        $stmt = $this->conn->prepare(
            "INSERT INTO comments (User_id, Video_id, Content, Created_at)
            VALUES (?, ?, ?, NOW())"
        );

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("iis", $userId, $videoId, $content);

        return $stmt->execute();
    }

    public function getByVideo(int $videoId): mysqli_result|false {
        $stmt = $this->conn->prepare(
            "SELECT comments.*, users.Email
             FROM comments
             JOIN users ON comments.User_id = users.Id
             WHERE comments.Video_id = ?
             ORDER BY comments.Created_at DESC"
        );

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $videoId);
        $stmt->execute();

        return $stmt->get_result();
    }
}
?>
