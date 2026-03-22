<?php
class Customer {
    private $conn;
    private $table = "customer";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($name, $email) {
        if (empty($name) || empty($email)) {
            return ["error" => true, "message" => "Fields required"];
        }

        $stmt = $this->conn->prepare(
            "INSERT INTO $this->table (full_name, email)
             VALUES (:name, :email)"
        );

        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":email", $email);

        if ($stmt->execute()) {
            return ["message" => "Customer added"];
        }

        return ["error" => true];
    }
}