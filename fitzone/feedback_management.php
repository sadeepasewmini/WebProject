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

// Delete feedback functionality
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_sql = "DELETE FROM feedbacks WHERE id = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $delete_id);
    
    if ($delete_stmt->execute()) {
        echo "Feedback deleted successfully!";
    } else {
        echo "Error deleting feedback: " . $delete_stmt->error;
    }

    // Close statement
    $delete_stmt->close();
}

// SQL query to retrieve all feedback
$sql = "SELECT id, name, email, feedback, created_at FROM feedbacks";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="feedback managment1.css" />
    <link rel="stylesheet" href="feedback_managment.css">
</head>
<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
          
         
        </div>
    </header>
<body>

    <h2>Feedback Management</h2>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Feedback</th>
            <th>Submitted At</th>
            <th>Actions</th>
        </tr>

        <?php
        // Display feedback entries
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row['id'] . "</td>
                        <td>" . $row['name'] . "</td>
                        <td>" . $row['email'] . "</td>
                        <td>" . $row['feedback'] . "</td>
                        <td>" . $row['created_at'] . "</td>
                        
                       
                        <td><a href='feedback_management.php?delete_id=" . $row['id'] . "' onclick='return confirm(\"Are you sure you want to delete this feedback?\")'>Delete</a></td>
                      
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No feedback found</td></tr>";
        }
        ?>

    </table>

</body>
</html>

<?php
// Close connection
$conn->close();
?>
