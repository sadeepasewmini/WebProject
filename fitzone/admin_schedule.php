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
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="admin schedule.css" />
    <link rel="stylesheet" href="admin_trainers.css">
</head>
<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
          
         
        </div>
    </header>
<body>

<h2>Manage Gym Schedule</h2>
<a href="add_shedule.php">Add New schedule</a>



<table border="1">
    <tr>
        <th>Day</th>
        <th>Morning</th>
        <th>Afternoon</th>
        <th>Evening</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['day'] ?></td>
            <td><?= $row['morning'] ?></td>
            <td><?= $row['afternoon'] ?></td>
            <td><?= $row['evening'] ?></td>
            <td>
                <a href="edit_schedule.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="admin_schedule.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
