<?php

class videolikes {
private mysqli $conn;

    public function __construct(mysqli $conn) {
        $this->conn = $conn;
    }


    public function create(int $userId, int$videoId):bool {
        $stmt = $this->conn->prepare(
               "INSERT IGNORE INTO videolikes (User_id, Video_id, Created_at)
             VALUES (?, ?, NOW())"
        );


        $stmt->bind_param("ii", $userId, $videoId);

        return $stmt->execute();
    }

    public function countByVideo(int $videoId): int {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM videolikes WHERE Video_id = ?"
        );

        $stmt->bind_param("i", $videoId);
        $stmt->execute();

        return (int)$stmt->get_result()->fetch_assoc()['total'];
    }
}
?>
