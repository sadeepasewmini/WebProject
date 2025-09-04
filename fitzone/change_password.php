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

// Process the password change form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $email = $_POST['email'];
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate form inputs
    if (empty($email) || empty($old_password) || empty($new_password) || empty($confirm_password)) {
        echo "<script>alert('All fields are required!'); window.location.href='change_password_form.html';</script>";
        exit();
    }

    if ($new_password !== $confirm_password) {
        echo "<script>alert('New passwords do not match!'); window.location.href='change_password_form.html';</script>";
        exit();
    }

    // Prepare SQL query to get the user by email
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $hashed_password);

    if ($stmt->num_rows > 0) {
        $stmt->fetch();
        
        // Verify old password
        if (password_verify($old_password, $hashed_password)) {
            // Hash the new password
            $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update the password in the database
            $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
            $update_stmt->bind_param("ss", $new_hashed_password, $email);

            if ($update_stmt->execute()) {
                echo "<script>alert('Your password has been successfully changed!'); window.location.href='change_password_form.html';</script>";
                exit();
            } else {
                echo "<script>alert('Error updating password! Please try again.'); window.location.href='change_password_form.html';</script>";
                exit();
            }

            $update_stmt->close();
        } else {
            echo "<script>alert('Incorrect old password!'); window.location.href='change_password_form.html';</script>";
            exit();
        }
    } else {
        echo "<script>alert('No user found with that email address!'); window.location.href='change_password_form.html';</script>";
        exit();
    }

    // Close statements
    $stmt->close();
}

// Close the connection
$conn->close();
?>
