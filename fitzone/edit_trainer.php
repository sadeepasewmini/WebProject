<?php
include 'db_connect.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM trainers WHERE id=$id");
$trainer = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $image = $_POST['image'];

    $conn->query("UPDATE trainers SET name='$name', category='$category', price='$price', email='$email', phone='$phone', image='$image' WHERE id=$id");
    header("Location: admin_trainers.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Trainer</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="add_trainers.css">
</head>
<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
          
         
        </div>
    </header>
<body>
    <h2>Edit Trainer</h2>
    <form method="POST">
    <label> Name:</label>
        
<input type="text" name="name" value="<?= $trainer['name'] ?>" required>
<label> Category:</label>
        <select name="category">
            <option value="Gents">Gents</option>
            <option value="Ladies">Ladies</option>
            <option value="Professional">Professional</option>
        </select>
        <label> Price:</label>
        <input type="number" name="price" value="<?= $trainer['price'] ?>" required>
        <label> Email:</label>
        <input type="email" name="email" value="<?= $trainer['email'] ?>" required>
        <label> phone:</label>
        <input type="text" name="phone" value="<?= $trainer['phone'] ?>" required>
        <label> image:</label>
        <input type="text" name="image" value="<?= $trainer['image'] ?>" required>
        <button type="submit">Update Trainer</button>
    </form>
</body>
</html>
