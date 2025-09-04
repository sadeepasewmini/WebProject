<?php
include 'db_connect.php';

// Check if the staff ID is provided
if (!isset($_GET['id'])) {
    header("Location: admin_staff.php");
    exit();
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM staff WHERE id=$id");

if ($result->num_rows == 0) {
    echo "Staff member not found!";
    exit();
}

$staff = $result->fetch_assoc();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Update password only if a new one is provided
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $conn->query("UPDATE staff SET name='$name', email='$email', phone='$phone', password='$password' WHERE id=$id");
    } else {
        $conn->query("UPDATE staff SET name='$name', email='$email', phone='$phone' WHERE id=$id");
    }

    header("Location: admin_staff.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Staff</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="admin_staff.css">
</head>
<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
          
         
        </div>
    </header>
<body>
    <h2>Update Staff Details</h2>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?= $staff['name'] ?>" required><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?= $staff['email'] ?>" required><br>

        <label>Phone:</label>
        <input type="text" name="phone" value="<?= $staff['phone'] ?>" required><br>

        <label>New Password (Leave blank to keep the same):</label>
        <input type="password" name="password"><br>

        <button type="submit" class="edit-trainer">Update Staff</button>
    </form>
</body>
</html>
