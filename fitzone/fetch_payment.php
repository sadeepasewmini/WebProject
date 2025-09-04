<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fitzone";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed."]));
}

// Fetch the most recent payment entry
$sql = "SELECT user_name AS user_name, user_email, user_phone, schedule_id,  membership_id, trainer_id, additional_charges, total_amount 
        FROM payments ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo json_encode($result->fetch_assoc());
} else {
    echo json_encode(["error" => "No payment record found."]);
}

$conn->close();
?>
