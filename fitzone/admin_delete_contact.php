<?php
include 'db_connect.php'; // Ensure this contains the database connection

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare delete query
    $stmt = $conn->prepare("DELETE FROM contacts WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Contact deleted successfully!'); window.location.href='admin_contacts.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
