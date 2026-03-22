<?php
require_once __DIR__ . "/../models/Order.php";

class OrderController {
    private $order;

    public function __construct($db) {
        $this->order = new Order($db);
    }

    public function create($data) {
        if (!isset($data['customer_id']) || !isset($data['product_id']) || !isset($data['quantity'])) {
            http_response_code(400);
            return ["error" => true, "message" => "Missing fields"];
        }

        return $this->order->create(
            $data['customer_id'],
            $data['product_id'],
            $data['quantity']
        );
    }

    public function getAll() {
        return $this->order->getAll();
    }

    public function update($id, $data) {
        if (!isset($data['status'])) {
            http_response_code(400);
            return ["error" => true, "message" => "Status required"];
        }

        return $this->order->updateStatus($id, $data['status']);
    }
}