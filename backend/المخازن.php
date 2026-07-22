<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/get' => 'get',
    '/create' => 'create',
    '/update/:id' => 'update',
    '/delete/:id' => 'delete'
);

// Get route
$route = $_SERVER['REQUEST_URI'];
foreach ($routes as $pattern => $method) {
    if (preg_match('/^' . preg_quote($pattern, '/') . '$/', $route, $matches)) {
        $route = $method;
        break;
    }
}

// Call corresponding method
switch ($route) {
    case 'get':
        get();
        break;
    case 'create':
        create();
        break;
    case 'update':
        update($matches['id']);
        break;
    case 'delete':
        delete($matches['id']);
        break;
}

// Helper function to get data from database
function get_data($query) {
    global $pdo;
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Helper function to validate and sanitize input data
function validate_input($data) {
    $errors = array();
    if (!isset($data['name']) || empty($data['name'])) {
        $errors[] = 'Name is required';
    }
    if (!isset($data['address']) || empty($data['address'])) {
        $errors[] = 'Address is required';
    }
    return $errors;
}

// GET method
function get() {
    global $pdo;
    $query = 'SELECT * FROM stores';
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $stores = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($stores);
}

// POST method
function create() {
    global $pdo;
    $input = json_decode(file_get_contents('php://input'), true);
    $errors = validate_input($input);
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(array('error' => $errors));
        exit;
    }
    $query = 'INSERT INTO stores (name, address) VALUES (:name, :address)';
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':address', $input['address']);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Store created successfully'));
}

// PUT method
function update($id) {
    global $pdo;
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $input = json_decode(file_get_contents('php://input'), true);
    $errors = validate_input($input);
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(array('error' => $errors));
        exit;
    }
    $query = 'UPDATE stores SET name = :name, address = :address WHERE id = :id';
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':address', $input['address']);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Store updated successfully'));
}

// DELETE method
function delete($id) {
    global $pdo;
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $query = 'DELETE FROM stores WHERE id = :id';
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Store deleted successfully'));
}