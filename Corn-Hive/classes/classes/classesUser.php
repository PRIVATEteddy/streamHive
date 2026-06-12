<?php

class Users {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function register($Email, $UserPassword) {
        $Email = htmlspecialchars($Email);
        $UserPassword = htmlspecialchars($UserPassword);

        $hash = password_hash($UserPassword, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (Email, UserPassword)
        VALUES ( '$Email','$hash')";

        if ($this->conn->query($sql) === TRUE) {
            echo "Account Created";
        } else {
            echo "Failed to Create Account: " . $sql . "<br>" . $this->conn->error;
        }
    }

    public function login($email, $password) {
        $sql = "SELECT * FROM users WHERE Email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row && password_verify($password, $row["UserPassword"])) {
            return $row;
        } else {
            return false;
        }
    }
}

?>
