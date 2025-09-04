<?php
include 'db_connect.php';

// Handle Add Schedule
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_schedule'])) {
    $day = $_POST['day'];
    $morning = $_POST['morning'];
    $afternoon = $_POST['afternoon'];
    $evening = $_POST['evening'];

    $sql = "INSERT INTO schedule (day, morning, afternoon, evening) VALUES ('$day', '$morning', '$afternoon', '$evening')";
    $conn->query($sql);
}

// Handle Update Schedule
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_schedule'])) {
    $id = $_POST['id'];
    $day = $_POST['day'];
    $morning = $_POST['morning'];
    $afternoon = $_POST['afternoon'];
    $evening = $_POST['evening'];

    $sql = "UPDATE schedule SET day='$day', morning='$morning', afternoon='$afternoon', evening='$evening' WHERE id=$id";
    $conn->query($sql);
}

// Handle Delete Schedule
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM schedule WHERE id=$id");
}

// Fetch Schedule
$result = $conn->query("SELECT * FROM schedule");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Schedule</title>
   
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="edit_shedule.css" >
</head>
<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
          
         
        </div>
    </header>
<body>

<h2>Manage Gym Schedule</h2>

<form method="POST">
    <label>Day:</label>
    <input type="text" name="day" required>
    <label>Morning:</label>
    <input type="text" name="morning" required>
    <label>Afternoon:</label>
    <input type="text" name="afternoon" required>
    <label>Evening:</label>
    <input type="text" name="evening" required>
    <button type="submit" name="add_schedule">Add Schedule</button>
</form>