<?php
class Order {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($customer_id, $product_id, $quantity) {

        if ($quantity <= 0) {
            return ["error" => true, "message" => "Quantity must be > 0"];
        }

        // Get product price
        $stmt = $this->conn->prepare("SELECT price FROM product WHERE product_id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if (!$product) {
            return ["error" => true, "message" => "Invalid product"];
        }

        // Check customer
        $stmt = $this->conn->prepare("SELECT * FROM customer WHERE customer_id = ?");
        $stmt->execute([$customer_id]);

        if (!$stmt->fetch()) {
            return ["error" => true, "message" => "Invalid customer"];
        }

        $total = $product['price'] * $quantity;

        $stmt = $this->conn->prepare(
            "INSERT INTO orders (customer_id, product_id, quantity, total_amount)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([$customer_id, $product_id, $quantity, $total]);

        return ["message" => "Order created", "total" => $total];
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM orders");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status) {
        $stmt = $this->conn->prepare(
            "UPDATE orders SET order_status = ? WHERE order_id = ?"
        );

        if ($stmt->execute([$status, $id])) {
            return ["message" => "Updated"];
        }

        return ["error" => true];
    }
}