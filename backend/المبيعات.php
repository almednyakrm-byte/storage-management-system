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

// Handle GET request
if (isset($_GET['action']) && $_GET['action'] == 'get_all') {
    // Select all sales
    $stmt = $pdo->prepare('SELECT * FROM المبيعات');
    $stmt->execute();
    $sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($sales);
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_one') {
    // Select one sale by ID
    $id = $_GET['id'];
    $stmt = $pdo->prepare('SELECT * FROM المبيعات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $sale = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($sale) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($sale);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Sale not found'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_by_customer') {
    // Select all sales by customer ID
    $customer_id = $_GET['customer_id'];
    $stmt = $pdo->prepare('SELECT * FROM المبيعات WHERE customer_id = :customer_id');
    $stmt->bindParam(':customer_id', $customer_id);
    $stmt->execute();
    $sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($sales);
}

// Handle POST request
if (isset($_POST['action']) && $_POST['action'] == 'create') {
    // Validate input
    if (!isset($input['customer_id']) || !isset($input['total'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    // Sanitize input
    $customer_id = filter_var($input['customer_id'], FILTER_SANITIZE_NUMBER_INT);
    $total = filter_var($input['total'], FILTER_SANITIZE_NUMBER_FLOAT);
    // Insert sale
    $stmt = $pdo->prepare('INSERT INTO المبيعات (customer_id, total) VALUES (:customer_id, :total)');
    $stmt->bindParam(':customer_id', $customer_id);
    $stmt->bindParam(':total', $total);
    if ($stmt->execute()) {
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Sale created successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to create sale'));
    }
}

// Handle PUT request
if (isset($_PUT['action']) && $_PUT['action'] == 'update') {
    // Validate input
    if (!isset($input['id']) || !isset($input['customer_id']) || !isset($input['total'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    // Sanitize input
    $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
    $customer_id = filter_var($input['customer_id'], FILTER_SANITIZE_NUMBER_INT);
    $total = filter_var($input['total'], FILTER_SANITIZE_NUMBER_FLOAT);
    // Check if user is admin
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    // Update sale
    $stmt = $pdo->prepare('UPDATE المبيعات SET customer_id = :customer_id, total = :total WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':customer_id', $customer_id);
    $stmt->bindParam(':total', $total);
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Sale updated successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to update sale'));
    }
}

// Handle DELETE request
if (isset($_DELETE['action']) && $_DELETE['action'] == 'delete') {
    // Validate input
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    // Sanitize input
    $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
    // Check if user is admin
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    // Delete sale
    $stmt = $pdo->prepare('DELETE FROM المبيعات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Sale deleted successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to delete sale'));
    }
}