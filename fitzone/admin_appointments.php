<?php
include 'db_connect.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM appointments WHERE id=$id");
    echo "<script>alert('Appointment deleted successfully!'); window.location.href='admin_appointments.php';</script>";
}

$result = $conn->query("SELECT a.id, a.name, a.email, a.appointment_date, a.schedule_time, 
                        m.plan_name AS membership, t.name AS trainer 
                        FROM appointments a 
                        JOIN memberships m ON a.membership_id = m.id 
                        JOIN trainers t ON a.trainer_id = t.id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Manage Appointments</title>
    <link rel="stylesheet" href="admin appoitment.css" />
    <link rel="stylesheet" href="admin_trainers.css">
    
</head>
<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
          
         
        </div>
    </header>
<body>
    <h2>Appointment Management</h2>
    <table border="1">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Date</th>
            <th>Time</th>
            <th>Membership</th>
            <th>Trainer</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['appointment_date'] ?></td>
            <td><?= $row['schedule_time'] ?></td>
            <td><?= $row['membership'] ?></td>
            <td><?= $row['trainer'] ?></td>
            <td>
                <a href="update_appointment.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="admin_appointments.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>

                
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
