<?php
include 'db_connect.php'; // Ensure this contains the connection to your database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $schedule_id = $_POST['schedule'];
    $membership_id = $_POST['membership'];
    $trainer_id = $_POST['doctor'];
    $additional_charges = $_POST['additional-charges'];
    $total_amount = $_POST['total-amount'];

    // Prepare and execute the SQL query to insert data into the database
    $stmt = $conn->prepare("INSERT INTO payments (user_name, user_email, user_phone, schedule_id, membership_id, trainer_id, additional_charges, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiiddd", $name, $email, $phone, $schedule_id, $membership_id, $trainer_id, $additional_charges, $total_amount);
    
    if ($stmt->execute()) {
        echo "Payment successfully recorded!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
    
    // Close the connection
    $conn->close();
}
?>
