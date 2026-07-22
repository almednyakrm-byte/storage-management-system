<?php

// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response indicating success
    echo json_encode(array('success' => true, 'message' => 'User is already logged in'));
    exit;
}

// Handle the login action
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the required fields are present
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        echo json_encode(array('success' => false, 'message' => 'Please enter both username and password'));
        exit;
    }

    // Prepare the SQL query to select the user
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $_POST['username']);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the user exists
    if ($result->num_rows == 0) {
        echo json_encode(array('success' => false, 'message' => 'Invalid username or password'));
        exit;
    }

    // Fetch the user data
    $user = $result->fetch_assoc();

    // Verify the password
    if (!password_verify($_POST['password'], $user['password'])) {
        echo json_encode(array('success' => false, 'message' => 'Invalid username or password'));
        exit;
    }

    // If the password is correct, log the user in
    $_SESSION['user_id'] = $user['id'];
    echo json_encode(array('success' => true, 'message' => 'User logged in successfully'));
    exit;
}

// Handle the register action
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the required fields are present
    if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password']) || !isset($_POST['confirm_password'])) {
        echo json_encode(array('success' => false, 'message' => 'Please enter all required fields'));
        exit;
    }

    // Check if the password and confirm password match
    if ($_POST['password'] != $_POST['confirm_password']) {
        echo json_encode(array('success' => false, 'message' => 'Passwords do not match'));
        exit;
    }

    // Prepare the SQL query to insert the user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $_POST['username'], $_POST['email'], password_hash($_POST['password'], PASSWORD_DEFAULT));
    $stmt->execute();

    // Check if the user was inserted successfully
    if ($stmt->affected_rows == 1) {
        echo json_encode(array('success' => true, 'message' => 'User registered successfully'));
        exit;
    } else {
        echo json_encode(array('success' => false, 'message' => 'Failed to register user'));
        exit;
    }
}

// Handle the logout action
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    echo json_encode(array('success' => true, 'message' => 'User logged out successfully'));
    exit;
}

// Handle the session status check
if (isset($_GET['action']) && $_GET['action'] == 'status') {
    // Check if the user is logged in
    if (isset($_SESSION['user_id'])) {
        echo json_encode(array('success' => true, 'message' => 'User is logged in'));
        exit;
    } else {
        echo json_encode(array('success' => false, 'message' => 'User is not logged in'));
        exit;
    }
}

// If no action is specified, return an error
echo json_encode(array('success' => false, 'message' => 'Invalid action'));
exit;