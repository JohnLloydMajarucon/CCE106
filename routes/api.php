<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../controllers/ProductController.php";
require_once __DIR__ . "/../controllers/CustomerController.php";
require_once __DIR__ . "/../controllers/OrderController.php";

$db = (new Database())->connect();

$method = $_SERVER['REQUEST_METHOD'];
$uri = str_replace("/order-system/index.php", "", $_SERVER['REQUEST_URI']);

$data = json_decode(file_get_contents("php://input"), true);

header("Content-Type: application/json");


// PRODUCT
if ($uri == "/products" && $method == "POST") {
    $controller = new ProductController($db);
    echo json_encode($controller->create($data));
}

elseif ($uri == "/products" && $method == "GET") {
    $controller = new ProductController($db);
    echo json_encode($controller->getAll());
}


// CUSTOMER
elseif ($uri == "/customers" && $method == "POST") {
    $controller = new CustomerController($db);
    echo json_encode($controller->create($data));
}


// ORDER
elseif ($uri == "/orders" && $method == "POST") {
    $controller = new OrderController($db);
    echo json_encode($controller->create($data));
}

elseif ($uri == "/orders" && $method == "GET") {
    $controller = new OrderController($db);
    echo json_encode($controller->getAll());
}

elseif (preg_match("/\/orders\/(\d+)/", $uri, $matches) && $method == "PUT") {
    $controller = new OrderController($db);
    echo json_encode($controller->update($matches[1], $data));
}

else {
    http_response_code(404);
    echo json_encode(["error" => true, "message" => "Not Found"]);
}