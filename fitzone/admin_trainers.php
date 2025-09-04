<?php
include 'db_connect.php';

// Handle delete request
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM trainers WHERE id=$id");
    header("Location: admin_trainers.php");
    exit();
}

// Fetch all trainers
$result = $conn->query("SELECT * FROM trainers");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Trainers</title>
    <link rel="stylesheet" href="admin_trainers1.css" />
    <link rel="stylesheet" href="admin_trainers.css">
</head>
<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
          
         
        </div>
    </header>
<body>
    <h2>Manage Trainers</h2>
    <a href="add_trainer.php">Add New Trainer</a>
    <table border="1">
        <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['name'] ?></td>
                <td><?= $row['category'] ?></td>
                <td>$<?= $row['price'] ?>/month</td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><img src="<?= $row['image'] ?>" width="50"></td>
                <td>
                    <a href="edit_trainer.php?id=<?= $row['id'] ?>">Edit</a>
                    <a href="admin_trainers.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
