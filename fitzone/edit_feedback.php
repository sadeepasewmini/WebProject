<?php
$servername = "localhost";
$username = "root";  // Your MySQL username
$password = "";  // Your MySQL password
$dbname = "fitzone";  // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Fetch existing feedback details
    $sql = "SELECT id, name, email, feedback FROM feedbacks WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $feedback = $result->fetch_assoc();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $feedback_text = $_POST['feedback'];

        // Update feedback
        $update_sql = "UPDATE feedbacks SET name = ?, email = ?, feedback = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("sssi", $name, $email, $feedback_text, $id);

        if ($update_stmt->execute()) {
            header("Location: feedback_management.php");
            exit();
        } else {
            echo "Error updating feedback: " . $update_stmt->error;
        }
        $update_stmt->close();
    }
} else {
    echo "No feedback found to edit.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Feedback</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="feedback_mana.css">
</head>
<body>

    <h2>Edit Feedback</h2>
    <form method="POST">
        <label for="name">Name:</label>
        <input type="text" name="name" value="<?= $feedback['name'] ?>" required>
        
        <label for="email">Email:</label>
        <input type="email" name="email" value="<?= $feedback['email'] ?>" required>
        
        <label for="feedback">Feedback:</label>
        <textarea name="feedback" required><?= $feedback['feedback'] ?></textarea>

        <button type="submit">Update Feedback</button>
    </form>

</body>
</html>

<?php
// Close connection
$conn->close();
?>
