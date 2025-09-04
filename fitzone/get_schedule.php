<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "fitzone");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the schedule is set in the request
if (isset($_GET['schedule'])) {
    $schedule = $_GET['schedule'];

    // Fetch time slots for the selected schedule
    $stmt = $conn->prepare("SELECT morning, afternoon, evening FROM schedule WHERE day = ?");
    $stmt->bind_param("s", $schedule);
    $stmt->execute();
    $result = $stmt->get_result();

    $timeSlots = [];

    if ($row = $result->fetch_assoc()) {
        // Merge all time slots into an array
        $timeSlots = array_merge(
            explode(',', $row['morning']),
            explode(',', $row['afternoon']),
            explode(',', $row['evening'])
        );
    }

    // Return JSON response
    echo json_encode($timeSlots);
}

// Close the connection
$conn->close();
?>
