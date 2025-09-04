<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "fitzone");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all appointments with JOIN to get trainer name and membership plan
$sql = "SELECT a.id, a.name, a.email, a.appointment_date, a.schedule_time, 
               t.name AS trainer_name, m.plan_name AS membership_plan 
        FROM appointments a
        JOIN trainers t ON a.trainer_id = t.id
        JOIN memberships m ON a.membership_id = m.id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Appointments</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
            background-color: #f4f4f4;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        .action-btn {
            text-decoration: none;
            padding: 5px 10px;
            color: white;
            border-radius: 5px;
            margin: 5px;
        }
        .update-btn {
            background-color: #2196F3;
        }
        .delete-btn {
            background-color: #f44336;
        }
    </style>
    <script>
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this appointment?")) {
                window.location.href = "delete_appointment.php?id=" + id;
            }
        }
    </script>
</head>
<body>
    <h1>Manage Appointments</h1>
    <table>
        <thead>
            <tr>
                <th>Appointment ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Date</th>
                <th>Time</th>
                <th>Trainer</th>
                <th>Membership Plan</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>{$row['id']}</td>";
                    echo "<td>{$row['name']}</td>";
                    echo "<td>{$row['email']}</td>";
                    echo "<td>{$row['appointment_date']}</td>";
                    echo "<td>{$row['schedule_time']}</td>";
                    echo "<td>{$row['trainer_name']}</td>";
                    echo "<td>{$row['membership_plan']}</td>";
                    echo "<td>
                            <a href='update_appointment.php?id={$row['id']}' class='action-btn update-btn'>Update</a>
                            <a href='#' onclick='confirmDelete({$row['id']})' class='action-btn delete-btn'>Delete</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8'>No appointments found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>

<?php
// Close connection
$conn->close();
?>
