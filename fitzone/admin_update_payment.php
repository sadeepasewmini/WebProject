<?php
include 'db_connect.php'; // Ensure this contains the connection to your database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $payment_id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $schedule_id = $_POST['schedule'];
    $membership_id = $_POST['membership'];
    $trainer_id = $_POST['doctor'];
    $additional_charges = $_POST['additional-charges'];
    $total_amount = $_POST['total-amount'];

    // Prepare and execute the SQL query to update the payment record
    $stmt = $conn->prepare("UPDATE payments SET user_name = ?, user_email = ?, user_phone = ?, schedule_id = ?, membership_id = ?, trainer_id = ?, additional_charges = ?, total_amount = ? WHERE id = ?");
    $stmt->bind_param("sssiidddi", $name, $email, $phone, $schedule_id, $membership_id, $trainer_id, $additional_charges, $total_amount, $payment_id);

    if ($stmt->execute()) {
        echo "Payment successfully updated!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();

    // Close the connection
    $conn->close();
}
?>
