<?php
// Database connection
$servername = "localhost";
$username = "root"; // change to your DB username
$password = ""; // change to your DB password
$dbname = "fitzone"; // change to your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $admin_email = $_POST['admin_email'];
    $admin_password = $_POST['admin_password'];

    // Prepare SQL query to check admin credentials
    $sql = "SELECT * FROM admins WHERE email = '$admin_email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Admin exists
        $row = $result->fetch_assoc();
        
        // Check if the password is correct (In real apps, you should hash the password and compare)
        if ($admin_password == $row['password']) {
            echo "Admin login successful!";
            header("Location:admin_dash.html");
            exit;
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No admin found with that email.";
    }

    // Close connection
    $conn->close();
}
?>
