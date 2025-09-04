<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM appointments WHERE id=$id");
    $appointment = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $appointment_date = $_POST['date'];
    $schedule_time = $_POST['time'];
    $membership_id = $_POST['membership'];
    $trainer_id = $_POST['trainer'];

    $sql = "UPDATE appointments SET 
            name='$name', 
            email='$email', 
            appointment_date='$appointment_date', 
            schedule_time='$schedule_time',
            membership_id='$membership_id', 
            trainer_id='$trainer_id' 
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Appointment updated successfully!'); window.location.href='admin_appointments.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}

$schedule_result = $conn->query("SELECT * FROM schedule");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Appointment</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="admin_trainers.css">
    <link rel="stylesheet" href="edit appointment.css">
</head>
<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
          
         
        </div>
    </header>
<body>
    <h2>Edit Appointment</h2>
    <form action="" method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?= $appointment['name'] ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= $appointment['email'] ?>" required>

        <label>Appointment Date:</label>
        <input type="date" name="date" value="<?= $appointment['appointment_date'] ?>" required>

        <label>Schedule Time:</label>
        <select name="time" required>
            <option value="<?= $appointment['schedule_time'] ?>" selected><?= $appointment['schedule_time'] ?></option>
            <?php while ($row = $schedule_result->fetch_assoc()): ?>
                <option value="<?= $row['morning'] ?>"><?= $row['morning'] ?> (Morning)</option>
                <option value="<?= $row['afternoon'] ?>"><?= $row['afternoon'] ?> (Afternoon)</option>
                <option value="<?= $row['evening'] ?>"><?= $row['evening'] ?> (Evening)</option>
            <?php endwhile; ?>
        </select>

        <label>Membership:</label>
        <select name="membership" required>
            <option value="<?= $appointment['membership_id'] ?>" selected><?= $appointment['membership_id'] ?></option>
            <?php
            $result = $conn->query("SELECT * FROM memberships");
            while ($row = $result->fetch_assoc()) {
                echo "<option value='{$row['id']}'>{$row['plan_name']}</option>";
            }
            ?>
        </select>

        <label>Trainer:</label>
        <select name="trainer" required>
            <option value="<?= $appointment['trainer_id'] ?>" selected><?= $appointment['trainer_id'] ?></option>
            <?php
            $result = $conn->query("SELECT * FROM trainers");
            while ($row = $result->fetch_assoc()) {
                echo "<option value='{$row['id']}'>{$row['name']}</option>";
            }
            ?>
        </select>

        <button type="submit">Update Appointment</button>
    </form>
</body>
</html>
