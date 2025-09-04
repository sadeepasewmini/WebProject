<?php
include 'db_connect.php';

// Handle delete request
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM staff WHERE id=$id");
    header("Location: admin_staff.php");
    exit();
}

// Fetch all staff members
$result = $conn->query("SELECT * FROM staff");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Staff</title>
    <link rel="stylesheet" href="admin_staff1.css" />
    <link rel="stylesheet" href="admin_staff.css">
</head>
<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
          
         
        </div>
    </header>
<body>
    <h2>Manage Staff</h2>
    <a href="add_staff.php" class="add-trainer">Add New Staff</a>
    <table border="1">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td>
    <a href="update_staff.php?id=<?= $row['id'] ?>" class="edit-trainer">Edit</a>
    <a href="admin_staff.php?delete=<?= $row['id'] ?>" class="delete-trainer" onclick="return confirm('Are you sure?')">Delete</a>
</td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
