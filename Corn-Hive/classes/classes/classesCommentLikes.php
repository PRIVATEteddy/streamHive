<?php

class commentlikes {
private mysqli $conn;

    public function __construct(mysqli $conn) {
        $this->conn = $conn;
    }


    public function create(int $userId, int$commentId):bool {
        $stmt = $this->conn->prepare(
               "INSERT IGNORE INTO commentlikes (User_id, Comment_id, Created_at)
             VALUES (?, ?, NOW())"
        );


        $stmt->bind_param("ii", $userId, $commentId);

        return $stmt->execute();
    }

    public function countByComment(int $commentId): int {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM commentlikes WHERE Comment_id = ?"
        );

        $stmt->bind_param("i", $commentId);
        $stmt->execute();

        return (int)$stmt->get_result()->fetch_assoc()['total'];
    }
}
?>
