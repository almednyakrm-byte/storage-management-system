**create_المخازن.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);

    // Validate form data
    if (empty($name) || empty($address) || empty($phone)) {
        $error = 'Please fill in all fields.';
    } else {
        // Insert new record into database
        $query = "INSERT INTO المخازن (name, address, phone) VALUES ('$name', '$address', '$phone')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            // Redirect back to list page
            header('Location: list_المخازن.php');
            exit;
        } else {
            $error = 'Error adding new record.';
        }
    }
}

// Include header
require_once '../includes/header.php';

?>

<!-- Create new record form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-slate-900 mb-4">Create New Record</h2>
    <form id="create-form" method="post">
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-slate-900">Name</label>
            <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-500 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter name">
        </div>
        <div class="mb-4">
            <label for="address" class="block text-sm font-medium text-slate-900">Address</label>
            <input type="text" id="address" name="address" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-500 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter address">
        </div>
        <div class="mb-4">
            <label for="phone" class="block text-sm font-medium text-slate-900">Phone</label>
            <input type="text" id="phone" name="phone" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-500 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter phone">
        </div>
        <button type="submit" name="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create Record</button>
    </form>
    <?php if (isset($error)) : ?>
        <p class="text-red-500 mt-2"><?= $error ?></p>
    <?php endif; ?>
</div>

<!-- Include footer -->
<?php require_once '../includes/footer.php'; ?>


**create_المخازن.js**
javascript
$(document).ready(function() {
    $('#create-form').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: '../backend/المخازن.php',
            data: formData,
            success: function(response) {
                if (response === 'success') {
                    window.location.href = 'list_المخازن.php';
                } else {
                    alert('Error creating record.');
                }
            },
            error: function(xhr, status, error) {
                alert('Error creating record.');
            }
        });
    });
});


**../backend/المخازن.php**

<?php
// Include database connection
require_once '../config/db.php';

// Check if form data has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);

    // Validate form data
    if (empty($name) || empty($address) || empty($phone)) {
        echo 'error';
    } else {
        // Insert new record into database
        $query = "INSERT INTO المخازن (name, address, phone) VALUES ('$name', '$address', '$phone')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            echo 'success';
        } else {
            echo 'error';
        }
    }
}