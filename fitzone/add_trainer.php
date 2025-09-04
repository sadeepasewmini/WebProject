<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $image = $_POST['image']; // Ideally, you should handle file uploads

    $sql = "INSERT INTO trainers (name, category, price, email, phone, image) 
            VALUES ('$name', '$category', '$price', '$email', '$phone', '$image')";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_trainers.php");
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
    <title>Add Trainer</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="add_trainers.css">
</head>
<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
          
         
        </div>
    </header>
<body>
    <h2>Add New Trainer</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Trainer Name" required>
        <select name="category">
            <option value="Gents">Gents</option>
            <option value="Ladies">Ladies</option>
            <option value="Professional">Professional</option>
        </select>
        <input type="number" name="price" placeholder="Price" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <input type="text" name="image" placeholder="Image URL" required>
        <button type="submit">Add Trainer</button>
    </form>
</body>
</html>
