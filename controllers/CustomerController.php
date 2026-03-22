<?php
require_once __DIR__ . "/../models/Customer.php";

class CustomerController {
    private $customer;

    public function __construct($db) {
        $this->customer = new Customer($db);
    }

    public function create($data) {
        if (empty($data['name']) || empty($data['email'])) {
            http_response_code(400);
            return ["error" => true, "message" => "Fields required"];
        }

        return $this->customer->create($data['name'], $data['email']);
    }
}