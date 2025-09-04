<?php 
include 'db_connect.php'; // Ensure this contains the connection to your database

// Fetch trainers
$trainers_query = "SELECT id, name, price FROM trainers";
$trainers_result = $conn->query($trainers_query);

// Fetch memberships
$memberships_query = "SELECT id, plan_name, price FROM memberships";
$memberships_result = $conn->query($memberships_query);

// Fetch schedule data
$schedule_query = "SELECT * FROM schedule";
$schedule_result = $conn->query($schedule_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Payment</title>
    <link rel="stylesheet" href="StyleSheet2.css">
    <link rel="stylesheet" href="pay sheet.css">
</head>
<body>

<header>
    <h1>Fitzone Fitnes center</h1>
</header>

<section>
    <h2>Make a Payment</h2>
    <form id="payment-form" action="payment.php" method="POST">
   
    <label for="name">Full Name</label>
    <input type="text" id="name" name="name" placeholder="Enter patient full name" required>
    
    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="Enter patient email address" required>
    
    <label for="phone">Phone Number</label>
    <input type="tel" id="phone" name="phone" placeholder="Enter patient phone number" required>

    <!-- Schedule Dropdown -->
    <label for="schedule">Select Schedule</label>
    <select id="schedule" name="schedule" required>
        <option value="">--Select Schedule--</option>
        <?php while ($row = $schedule_result->fetch_assoc()) { ?>
            <option value="<?php echo $row['id']; ?>"><?php echo $row['day']; ?> (Morning: <?php echo $row['morning']; ?>, Afternoon: <?php echo $row['afternoon']; ?>, Evening: <?php echo $row['evening']; ?>)</option>
        <?php } ?>
    </select>

    <!-- Membership Dropdown -->
    <label for="membership">Select Membership</label>
    <select id="membership" name="membership" required onchange="updateTotal()">
        <option value="">--Choose Membership--</option>
        <?php while ($row = $memberships_result->fetch_assoc()) { ?>
            <option value="<?php echo $row['id']; ?>" data-price="<?php echo $row['price']; ?>"><?php echo $row['plan_name']; ?> (Price: LKR <?php echo $row['price']; ?>)</option>
        <?php } ?>
    </select>

    <!-- Trainer Dropdown -->
    <label for="doctor">Select Trainer</label>
    <select id="doctor" name="doctor" required onchange="updateTotal()">
        <option value="">--Choose Trainer--</option>
        <?php while ($row = $trainers_result->fetch_assoc()) { ?>
            <option value="<?php echo $row['id']; ?>" data-price="<?php echo $row['price']; ?>"><?php echo $row['name']; ?> (Price: LKR <?php echo $row['price']; ?>)</option>
        <?php } ?>
    </select>

    <!-- Additional Charges -->
    <label for="additional-charges">Additional Charges (LKR)</label>
    <input type="number" id="additional-charges" name="additional-charges" placeholder="Enter additional charges (if any)" value="0" oninput="updateTotal()">
    
    <!-- Total Amount -->
    <label for="total-amount">Total Amount (LKR)</label>
    <input type="text" id="total-amount" name="total-amount" readonly>

    <button type="submit">Submit Payment</button>
</form>

<script>
 function updateTotal() {
    const doctor = document.getElementById('doctor');
    const membership = document.getElementById('membership');
    const additionalCharges = parseFloat(document.getElementById('additional-charges').value) || 0;
    
    const doctorPrice = parseFloat(doctor.options[doctor.selectedIndex].getAttribute('data-price')) || 0;
    const membershipPrice = parseFloat(membership.options[membership.selectedIndex].getAttribute('data-price')) || 0;
    
    const total = doctorPrice + membershipPrice + additionalCharges;
    document.getElementById('total-amount').value = total.toFixed(2);
}

</script>

</body>
</html>
