<?php
require_once __DIR__ . "/../models/Product.php";

class ProductController {
    private $product;

    public function __construct($db) {
        $this->product = new Product($db);
    }

    public function create($data) {
        if (!isset($data['name']) || !isset($data['price']) || !isset($data['stock'])) {
            http_response_code(400);
            return ["error" => true, "message" => "Missing fields"];
        }

        return $this->product->create($data['name'], $data['price'], $data['stock']);
    }

    public function getAll() {
        return $this->product->getAll();
    }
}