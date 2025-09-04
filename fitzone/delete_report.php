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

if (isset($_GET['id'])) {
    $report_id = $_GET['id'];

    // Delete report from the database
    $delete_stmt = $conn->prepare("DELETE FROM reports WHERE id = ?");
    $delete_stmt->bind_param("i", $report_id);

    if ($delete_stmt->execute()) {
        echo "Report deleted successfully.";
    } else {
        echo "Error: " . $delete_stmt->error;
    }

    $delete_stmt->close();
} else {
    echo "No report ID provided!";
}

// Redirect back to the report management page
header("Location: report_management.php");
exit();

?>

<?php
// Close the connection
$conn->close();
?>
