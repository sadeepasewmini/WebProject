<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id']; // Logged-in user's ID

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fitzone";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['trainer_id']) && isset($_GET['membership_id'])) {
    $trainer_id = $_GET['trainer_id'];
    $membership_id = $_GET['membership_id'];

    // Insert into the 'purchases' table
    $sql = "INSERT INTO purchases (user_id, trainer_id, membership_id) VALUES ('$user_id', '$trainer_id', '$membership_id')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Purchase successful!'); window.location.href = 'user_dashboard.html';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
