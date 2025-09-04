<?php
include 'db_connect.php'; // Ensure this contains the connection to your database

if (isset($_GET['id'])) {
    // Get the payment ID from the URL
    $payment_id = $_GET['id'];

    // Prepare and execute the SQL query to delete the payment record
    $stmt = $conn->prepare("DELETE FROM payments WHERE id = ?");
    $stmt->bind_param("i", $payment_id);

    if ($stmt->execute()) {
        echo "Payment successfully deleted!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();

    // Close the connection
    $conn->close();
}
?>
