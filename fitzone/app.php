<?php include 'db_connect.php'; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $appointment_date = $_POST['date'];
    $schedule_time = $_POST['time'];
    $trainer_id = $_POST['trainer'];

    $sql = "INSERT INTO appointments (name, email, appointment_date, schedule_time, trainer_id) 
            VALUES ('$name', '$email', '$appointment_date', '$schedule_time', '$trainer_id')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Appointment booked successfully!'); window.location.href='app.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Book Appointment</title>
    <link rel="stylesheet" href="app.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        #menuSearch {
            padding: 8px;
            margin: 10px 0;
            width: 200px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        .buy-button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            text-align: center;
            font-size: 14px;
        }

        .buy-button:hover {
            background-color: #45a049;
        }

        select, input[type="date"], input[type="time"] {
            width: 100%;
            padding: 8px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
    </style>

</head>
<header>
    <div class="container">
        <h1>FitZone Fitness Center</h1>
    </div>
</header>

<body>
<section id="appointment">
    <div class="container">
        <h2>Schedule an Appointment</h2>
        <form action="" method="POST">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="date">Appointment Date:</label>
            <input type="date" id="date" name="date" required onchange="loadSchedule()">

            <label for="time">Select Schedule:</label>
            <select id="time" name="time" required>
                <option value="">--Select a Time Slot--</option>
            </select>

            <label for="trainer">Select Trainer:</label>
            <select id="trainer" name="trainer" required>
                <option value="">--Choose Trainer--</option>
                <?php
                $result = $conn->query("SELECT id, name FROM trainers");
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='{$row['id']}'>{$row['name']}</option>";
                }
                ?>
            </select>

            <button type="submit">Book Appointment</button>
        </form>
    </div>
</section>

<script>
function loadSchedule() {
    let selectedDate = document.getElementById('date').value;
    let day = new Date(selectedDate).toLocaleString('en-us', {weekday: 'long'});

    $.ajax({
        url: "fetch_schedule.php",
        type: "POST",
        data: { day: day },
        success: function(response) {
            $('#time').html(response);
        }
    });
}
</script>

<footer>
    <p>&copy; 2025 FitZone Fitness Center. All Rights Reserved.</p>
    <nav>
        <ul class="footer-nav">
            <li><a href="#privacy-policy">Privacy Policy</a></li>
            <li><a href="#terms-of-service">Terms of Service</a></li>
        </ul>
    </nav>
</footer>
</body>
</html>
