<?php
// Database connection
$servername = "localhost";
$username = "root";  // change to your DB username
$password = "";  // change to your DB password
$dbname = "fitzone";  // change to your DB name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch trainers from the database
$trainers_sql = "SELECT * FROM trainers";
$trainers_result = $conn->query($trainers_sql);

// Fetch memberships from the database
$memberships_sql = "SELECT * FROM memberships";
$memberships_result = $conn->query($memberships_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy Trainer and Membership</title>
    <link rel="stylesheet" href="membership.css">
    <link rel="stylesheet" href="trainers.css">
</head>
<body>

<h2 style="text-align: center;">Buy a Trainer and Membership</h2>

<!-- Membership Section -->
<div class="membership-container">
    <?php while ($membership = $memberships_result->fetch_assoc()) { ?>
        <div class="membership-card">
            <h3><?php echo $membership['plan_name']; ?></h3>
            <p><?php echo $membership['description']; ?></p>
            <p class="price">Price: $<?php echo $membership['price']; ?></p>
            <a href="purchase.php?membership_id=<?php echo $membership['id']; ?>">
                <button class="buy-button">Buy Membership</button>
            </a>
        </div>
    <?php } ?>
</div>

<!-- Trainer Section -->
<div class="trainer-container">
    <?php while ($trainer = $trainers_result->fetch_assoc()) { ?>
        <div class="trainer-card">
            <img src="<?php echo $trainer['image']; ?>" alt="Trainer Image" width="100" height="100">
            <h3><?php echo $trainer['name']; ?></h3>
            <p>Category: <?php echo $trainer['category']; ?></p>
            <p>Price: $<?php echo $trainer['price']; ?></p>
            <a href="purchase.php?trainer_id=<?php echo $trainer['id']; ?>">
                <button class="buy-button">Buy Trainer</button>
            </a>
        </div>
    <?php } ?>
</div>

</body>
</html>

<?php
$conn->close();
?>
