<?php
$servername = "localhost";
$username = "root";  // Your MySQL username
$password = "";  // Your MySQL password
$dbname = "fitzone";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $email = $_POST['user_email'];
    $password = $_POST['user_password'];

    // Check for admin login
    if ($email == "admin@gmail.com" && $password == "admin123") {
        // Redirect to admin dashboard if admin credentials are correct
        header("Location: admin_dash.html");
        exit;
    }

    // Check for staff login
    if ($email == "staff@gmail.com" && $password == "staff123") {
        // Redirect to staff dashboard if staff credentials are correct
        echo "<script type='text/javascript'>
            alert('Login successful!');
            window.location.href = 'staff_dash.html';
          </script>";
        exit;
        
    }

    // Retrieve user from the database for normal login
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Check if password matches
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Redirect to user dashboard if login is successful
            echo "<script type='text/javascript'>
            alert('Login successful!');
            window.location.href = 'user_dash.html';
          </script>";
           
            exit;
        } else {
            echo "<script type='text/javascript'>
            alert('Invalid Password!');
            window.location.href = 'login.html';
          </script>";
        }
    } else {
        echo "<script type='text/javascript'>
        alert('No user found with that email!');
        window.location.href = 'login.html';
      </script>";
    }

    $conn->close();
}
?>
