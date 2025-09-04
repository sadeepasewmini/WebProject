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

$user_id = null; // Initialize variable to prevent undefined variable error

// Check if user email is entered
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = $_POST['email'];

    // Get user id based on email
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($user_id);
        $stmt->fetch();
    } else {
        echo "User not found with this email.";
        exit();
    }
    $stmt->close();
}

// Handle report submission only when the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['report_text']) && $user_id !== null) {
    $report_text = $_POST['report_text'];

    if (empty($report_text)) {
        echo "Report text is required!";
        exit();
    }

    // Insert report into the database
    $insert_stmt = $conn->prepare("INSERT INTO reports (user_id, report_text) VALUES (?, ?)");
    $insert_stmt->bind_param("is", $user_id, $report_text);

    if ($insert_stmt->execute()) {
        echo "Report added successfully.";
    } else {
        echo "Error: " . $insert_stmt->error;
    }

    $insert_stmt->close();
}

// Fetch existing reports only if user_id is set
$reports = [];
if ($user_id !== null) {
    $stmt = $conn->prepare("SELECT id, report_text, report_date FROM reports WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $reports[] = $row;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Management</title>
    <link rel="stylesheet" href="report.css" />
    <link rel="stylesheet" href="report_management.css">
</head>
<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
          
         
        </div>
    </header>
<body>

    <h2>Report Management for Patient</h2>

    <form action="report_management.php" method="POST">
        <label for="email">Patient Email:</label>
        <input type="email" name="email" required>
        <button type="submit">Search Patient</button>
    </form>

    <?php if ($user_id !== null): ?>
        <h3>Add Report</h3>
        <form action="report_management.php" method="POST">
            <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <textarea name="report_text" required placeholder="Enter the report"></textarea>
            <button type="submit">Submit Report</button>
        </form>

        <h3>Existing Reports</h3>
        <table border="1">
            <tr>
                <th>Report ID</th>
                <th>Report Text</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
            <?php if (!empty($reports)): ?>
                <?php foreach ($reports as $row): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['report_text']; ?></td>
                        <td><?php echo $row['report_date']; ?></td>
                        <td>
                            <a href='update_report.php?id=<?php echo $row['id']; ?>'>Update</a> | 
                            <a href='delete_report.php?id=<?php echo $row['id']; ?>'>Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan='4'>No reports found</td></tr>
            <?php endif; ?>
        </table>
    <?php endif; ?>

</body>
</html>

<?php
// Close the connection
$conn->close();
?>
