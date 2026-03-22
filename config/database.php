<?php
class Database {
    private $host = "localhost";
    private $db_name = "order_db";
    private $username = "root";
    private $password = "";

    public function connect() {
        $conn = null;

        try {
            $conn = new PDO("mysql:host=$this->host;dbname=$this->db_name",
                $this->username,
                $this->password
            );
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo json_encode(["error" => true, "message" => $e->getMessage()]);
        }

        return $conn;
    }
}