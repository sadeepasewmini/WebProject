<?php
include 'db_connect.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM schedule WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $day = $_POST['day'];
    $morning = $_POST['morning'];
    $afternoon = $_POST['afternoon'];
    $evening = $_POST['evening'];

    $conn->query("UPDATE schedule SET day='$day', morning='$morning', afternoon='$afternoon', evening='$evening' WHERE id=$id");
    header("Location: admin_schedule.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Schedule</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="edit_shedule.css" >
</head>
<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
          
         
        </div>
    </header>
<body>

<h2>Edit Schedule</h2>
<form method="POST">
    <label>Day:</label>
    <input type="text" name="day" value="<?= $row['day'] ?>" required>
    <label>Morning:</label>
    <input type="text" name="morning" value="<?= $row['morning'] ?>" required>
    <label>Afternoon:</label>
    <input type="text" name="afternoon" value="<?= $row['afternoon'] ?>" required>
    <label>Evening:</label>
    <input type="text" name="evening" value="<?= $row['evening'] ?>" required>
    <button type="submit">Update</button>
</form>

</body>
</html>
