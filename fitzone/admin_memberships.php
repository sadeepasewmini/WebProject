<?php
include 'db_connect.php';

// Delete Membership
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM memberships WHERE id=$id");
    header("Location: admin_memberships.php");
    exit();
}

// Add or Update Membership
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = isset($_POST['id']) ? $_POST['id'] : '';
    $plan_name = $_POST['plan_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    if ($id) {
        // Update
        $sql = "UPDATE memberships SET plan_name='$plan_name', description='$description', price='$price' WHERE id=$id";
    } else {
        // Insert
        $sql = "INSERT INTO memberships (plan_name, description, price) VALUES ('$plan_name', '$description', '$price')";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_memberships.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch Memberships
$result = $conn->query("SELECT * FROM memberships");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Memberships</title>
     <link rel="stylesheet" href="admin membership.css" />
    <link rel="stylesheet" href="admin_trainers.css">
</head>
<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
          
         
        </div>
    </header>
<body>
    <h2>Manage Memberships</h2>
    <a href="add_membership.php">Add New membership</a>
 

    <!-- Membership List -->

    <table border="1">
        <tr>
            <th>Plan Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['plan_name'] ?></td>
            <td><?= $row['description'] ?></td>
            <td>$<?= $row['price'] ?></td>
            <td>
                <a href="admin_memberships.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>|
                <a href="edit_membership.php?id=<?= $row['id'] ?>">Edit</a> 
            </td>
        </tr>
        <?php } ?>
    </table>

    <script>
        function editMembership(id, name, desc, price) {
            document.getElementById('id').value = id;
            document.getElementById('plan_name').value = name;
            document.getElementById('description').value = desc;
            document.getElementById('price').value = price;
        }
    </script>
</body>
</html>
