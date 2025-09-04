<?php
include 'db_connect.php';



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
     <link rel="stylesheet" href="login.css" />
     <link rel="stylesheet" href="edit_membership.css">
</head>
<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
          
         
        </div>
    </header>
<body>
    <h2>Manage Memberships</h2>

    <!-- Add/Edit Form -->
    <form method="POST">
       
        <input type="hidden" name="id" id="id">
        <label>Plan Name</label>
        <input type="text" name="plan_name" id="plan_name" placeholder="Plan Name" required>
        <label>Plan Description</label>
        <textarea name="description" id="description" placeholder="Plan Description" required></textarea>
        <label>Price</label>
        <input type="number" name="price" id="price" placeholder="Price" required>
        <button type="submit">Save</button>
    </form>

    <hr>