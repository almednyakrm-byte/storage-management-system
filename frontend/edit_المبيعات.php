**edit_المبيعات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details
$record = json_decode(file_get_contents('../backend/المبيعات.php?id=' . $id), true);

// Check if record exists
if (empty($record)) {
    echo 'Record not found';
    exit;
}

// Set page title and content
$page_title = 'Edit المبيعات';
$page_content = require_once 'template.php';

// Include template
require_once 'template.php';
?>

<script>
    // Fetch existing record details via GET
    fetch('../backend/المبيعات.php?id=<?php echo $id; ?>')
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data['name'];
            document.getElementById('description').value = data['description'];
            document.getElementById('price').value = data['price'];
        })
        .catch(error => console.error('Error:', error));
</script>

<form id="edit-form" class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-lg">
    <h2 class="text-2xl font-bold text-slate-900 mb-4">Edit المبيعات</h2>
    <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-slate-900">Name:</label>
        <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>
    <div class="mb-4">
        <label for="description" class="block text-sm font-medium text-slate-900">Description:</label>
        <textarea id="description" name="description" class="block w-full p-2 mt-1 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"></textarea>
    </div>
    <div class="mb-4">
        <label for="price" class="block text-sm font-medium text-slate-900">Price:</label>
        <input type="number" id="price" name="price" class="block w-full p-2 mt-1 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>
    <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Save Changes</button>
</form>

<script>
    // Handle form submission
    document.getElementById('edit-form').addEventListener('submit', function(event) {
        event.preventDefault();
        
        // Get form data
        const formData = new FormData(this);
        
        // Send AJAX PUT request
        fetch('../backend/المبيعات.php', {
            method: 'PUT',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Redirect to list page
                window.location.href = 'list_المبيعات.php';
            } else {
                console.error('Error:', data.error);
            }
        })
        .catch(error => console.error('Error:', error));
    });
</script>


**template.php**

<?php
// Set page title and content
$page_title = 'Edit المبيعات';
$page_content = '<h1>' . $page_title . '</h1>';

// Output page content
echo $page_content;
?>


**backend/المبيعات.php**

<?php
// Check if id is set
if (!isset($_GET['id'])) {
    http_response_code(400);
    exit;
}

// Get id
$id = $_GET['id'];

// Fetch existing record details
$record = json_decode(file_get_contents('data.json'), true);

// Check if record exists
if (empty($record[$id])) {
    http_response_code(404);
    exit;
}

// Return record details
echo json_encode($record[$id]);
?>


**data.json**
json
{
    "1": {
        "name": "Product 1",
        "description": "This is product 1",
        "price": 10.99
    },
    "2": {
        "name": "Product 2",
        "description": "This is product 2",
        "price": 9.99
    }
}


Note: This code assumes that you have a `data.json` file containing the existing records. You should replace this with your actual database or data storage solution.