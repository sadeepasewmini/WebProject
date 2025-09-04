<?php
include 'db_connect.php';

// Fetch staff member for editing
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM staff WHERE id=$id");
    $staff = $result->fetch_assoc();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'] ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $staff['password'];

    $query = "UPDATE staff SET name='$name', email='$email', phone='$phone', password='$password' WHERE id=$id";
    if ($conn->query($query)) {
        header("Location: admin_staff.php");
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
    <title>Edit Staff</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="admin_staff.css">
</head>
<body>
    <h2>Edit Staff</h2>
    <form method="POST" action="edit_staff.php?id=<?= $staff['id'] ?>">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?= $staff['name'] ?>" required><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?= $staff['email'] ?>" required><br>

        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" value="<?= $staff['phone'] ?>"><br>

        <label for="password">Password (Leave empty to keep current):</label>
        <input type="password" id="password" name="password"><br>

        <button type="submit">Update Staff</button>
    </form>
</body>
</html>
