<?php
class Product {
    private $conn;
    private $table = "product";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($name, $price, $stock) {
        if ($price <= 0 || $stock < 0) {
            return ["error" => true, "message" => "Invalid product values"];
        }

        $query = "INSERT INTO $this->table (product_name, price, stock_quantity)
                  VALUES (:name, :price, :stock)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":price", $price);
        $stmt->bindParam(":stock", $stock);

        if ($stmt->execute()) {
            return ["message" => "Product created"];
        }

        return ["error" => true, "message" => "Failed"];
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM $this->table");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}