<?php
$servername = "localhost";
$username = "root";  // Your MySQL username
$password = "";  // Your MySQL password
$dbname = "hospital_db";  // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $branch = $_POST['branch'];
    $doctor = $_POST['doctor'];

    // Validate if all fields are filled
    if (empty($name) || empty($email) || empty($date) || empty($time) || empty($branch) || empty($doctor)) {
        echo "All fields are required!";
        exit();
    }

    // Prepare SQL query to insert appointment data into the database
    $stmt = $conn->prepare("INSERT INTO appointments (name, email, date, time, branch, doctor) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $date, $time, $branch, $doctor);

    // Execute the query
    if ($stmt->execute()) {
        echo "Your appointment has been successfully scheduled!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
