<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);
if ($input === null) {
    $input = $_POST;
}

// Define table name
$tableName = 'الإصنع';

// Define validation rules
$validationRules = array(
    'id' => array('required' => true, 'numeric' => true),
    'name' => array('required' => true, 'string' => true),
    'description' => array('string' => true),
);

// Validate input data
$isValid = true;
$validationErrors = array();
foreach ($validationRules as $field => $rules) {
    if (isset($input[$field])) {
        if (isset($rules['required']) && empty($input[$field])) {
            $isValid = false;
            $validationErrors[] = $field . ' is required';
        }
        if (isset($rules['numeric']) && !is_numeric($input[$field])) {
            $isValid = false;
            $validationErrors[] = $field . ' must be a number';
        }
        if (isset($rules['string']) && !is_string($input[$field])) {
            $isValid = false;
            $validationErrors[] = $field . ' must be a string';
        }
    }
}

// If input is invalid, return error
if (!$isValid) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid input', 'validation_errors' => $validationErrors));
    exit;
}

// Sanitize input data
$sanitizedInput = array();
foreach ($input as $field => $value) {
    $sanitizedInput[$field] = htmlspecialchars($value);
}

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if user is admin
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get all records
    $stmt = $db->prepare('SELECT * FROM ' . $tableName);
    $stmt->execute();
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    echo json_encode($records);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is admin
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Insert new record
    $stmt = $db->prepare('INSERT INTO ' . $tableName . ' (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $sanitizedInput['name']);
    $stmt->bindParam(':description', $sanitizedInput['description']);
    $stmt->execute();
    http_response_code(201);
    echo json_encode(array('message' => 'Record created successfully'));
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Update existing record
    $stmt = $db->prepare('UPDATE ' . $tableName . ' SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $sanitizedInput['id']);
    $stmt->bindParam(':name', $sanitizedInput['name']);
    $stmt->bindParam(':description', $sanitizedInput['description']);
    $stmt->execute();
    http_response_code(200);
    echo json_encode(array('message' => 'Record updated successfully'));
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Delete existing record
    $stmt = $db->prepare('DELETE FROM ' . $tableName . ' WHERE id = :id');
    $stmt->bindParam(':id', $sanitizedInput['id']);
    $stmt->execute();
    http_response_code(200);
    echo json_encode(array('message' => 'Record deleted successfully'));
    exit;
}

http_response_code(405);
echo json_encode(array('error' => 'Method not allowed'));
exit;