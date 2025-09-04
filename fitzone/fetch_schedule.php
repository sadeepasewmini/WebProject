<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $day = $_POST['day'];
    $trainer_id = $_POST['trainer_id'];

    $stmt = $conn->prepare("SELECT time_slot FROM schedules WHERE day = ? AND trainer_id = ?");
    $stmt->bind_param("si", $day, $trainer_id);
    $stmt->execute();
    $result = $stmt->get_result();

    echo "<option value=''>--Select a Time Slot--</option>";
    while ($row = $result->fetch_assoc()) {
        echo "<option value='{$row['time_slot']}'>{$row['time_slot']}</option>";
    }
}
?>
