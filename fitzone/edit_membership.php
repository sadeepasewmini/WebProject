<?php
include 'db_connect.php';

// Fetch membership details if ID is provided
$membership = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM memberships WHERE id=$id");
    $membership = $result->fetch_assoc();
}

// Update Membership
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $plan_name = $_POST['plan_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $sql = "UPDATE memberships SET plan_name='$plan_name', description='$description', price='$price' WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: admin_memberships.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Membership</title>
    <link rel="stylesheet" href="login.css" />
  
    <link rel="stylesheet" href="edit_membership.css">

</head>
<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
          
         
        </div>
    </header>
<body>
    <h2>Edit Membership</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $membership['id'] ?? '' ?>">
        <label>Plan Name:</label>
        <input type="text" name="plan_name" value="<?= $membership['plan_name'] ?? '' ?>" required>
        
        <label>Description:</label>
        <textarea name="description" required><?= $membership['description'] ?? '' ?></textarea>
        
        <label>Price:</label>
        <input type="number" name="price" step="0.01" value="<?= $membership['price'] ?? '' ?>" required>
        
        <button type="submit">Update</button>
    </form>
</body>
</html>