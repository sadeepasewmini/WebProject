<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "fitzone");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the appointment ID from the URL
$appointment_id = $_GET['id'];

// Prepare SQL query to delete the appointment
$sql = "DELETE FROM appointments WHERE appointment_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $appointment_id);

// Execute the query
if ($stmt->execute()) {
    echo "Appointment deleted successfully!";
    header("Location: admin_view.php"); // Redirect back to the view page
} else {
    echo "Error: " . $stmt->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
