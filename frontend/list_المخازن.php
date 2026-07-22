**list_المخازن.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المخازن</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #2d3748;
            padding: 1rem;
            text-align: center;
        }
        .header .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #fff;
        }
        .header .nav {
            float: right;
        }
        .header .nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 1rem;
        }
        .header .nav a:hover {
            color: #ccc;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: left;
        }
        .table th {
            background-color: #2d3748;
            color: #fff;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"]:focus {
            outline: none;
            box-shadow: 0 0 0 0.25rem rgba(13, 130, 184, 0.5);
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">المخازن</div>
        <div class="nav">
            <a href="index.php">الرئيسية</a>
            <a href="profile.php"><?= $_SESSION['username'] ?></a>
            <a href="logout.php">تسجيل الخروج</a>
        </div>
    </div>
    <div class="container mx-auto p-4">
        <div class="flex justify-between mb-4">
            <h1 class="text-2xl font-bold">قائمة المخازن</h1>
            <a href="create_المخازن.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إضافة جديد</a>
        </div>
        <div class="search-bar">
            <input type="search" id="search" placeholder="بحث...">
            <button class="bg-slate-900 hover:bg-slate-700 text-white font-bold py-2 px-4 rounded" id="search-btn">بحث</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم المخزن</th>
                    <th>العنوان</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const searchBtn = document.getElementById('search-btn');
        const records = document.getElementById('records');

        searchBtn.addEventListener('click', async () => {
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                try {
                    const response = await fetch('../backend/المخازن.php', {
                        method: 'GET',
                        params: { search: searchQuery }
                    });
                    const data = await response.json();
                    records.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${record.name}</td>
                            <td>${record.address}</td>
                            <td>
                                <a href="edit_المخازن.php?id=${record.id}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                                <button class="bg-slate-900 hover:bg-slate-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        records.appendChild(row);
                    });
                } catch (error) {
                    console.error(error);
                }
            } else {
                try {
                    const response = await fetch('../backend/المخازن.php', {
                        method: 'GET'
                    });
                    const data = await response.json();
                    records.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${record.name}</td>
                            <td>${record.address}</td>
                            <td>
                                <a href="edit_المخازن.php?id=${record.id}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                                <button class="bg-slate-900 hover:bg-slate-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        records.appendChild(row);
                    });
                } catch (error) {
                    console.error(error);
                }
            }
        });

        async function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف هذا المخزن؟')) {
                try {
                    const response = await fetch('../backend/المخازن.php', {
                        method: 'DELETE',
                        params: { id }
                    });
                    if (response.ok) {
                        alert('تم حذف المخزن بنجاح');
                        window.location.reload();
                    } else {
                        alert('حدث خطأ أثناء حذف المخزن');
                    }
                } catch (error) {
                    console.error(error);
                }
            }
        }
    </script>
</body>
</html>

**backend/المخازن.php**

<?php
// Assuming you have a database connection established
require_once 'db.php';

if (isset($_GET['search'])) {
    $searchQuery = $_GET['search'];
    $query = "SELECT * FROM المخازن WHERE name LIKE '%$searchQuery%' OR address LIKE '%$searchQuery%'";
} else {
    $query = "SELECT * FROM المخازن";
}

$result = mysqli_query($conn, $query);
$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM المخازن WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false));
    }
} else {
    echo json_encode($data);
}
?>