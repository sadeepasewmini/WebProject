<?php
include 'db_connect.php';

$query = "SELECT * FROM trainers ORDER BY category";
$result = $conn->query($query);

$categories = ['Gents' => [], 'Ladies' => [], 'Professional' => []];

while ($row = $result->fetch_assoc()) {
    $categories[$row['category']][] = $row;
}

$conn->close();
?>

<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title></title>
    <link rel="stylesheet" href="train.css" />
    <style>
       /* Search Bar Styles */
       #menuSearchBar {
            padding: 8px;
            margin: 10px 0;
            width: 200px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            margin-bottom: 20px; /* Added margin to create space between search and menu */
        }

        /* Menu Bar Styles */
        .nav-links {
            display: flex;
            justify-content: space-between; /* Space between menu items */
            gap: 1rem;
            background-color: #28a745; /* Green background color */
            padding: 10px; /* Added padding for spacing */
            border-radius: 30px; /* Rounded corners for both sides */
            overflow: hidden; /* Ensures the rounded corners are preserved */
        }

        .nav-links li {
            list-style-type: none; /* Removes default list styling */
        }

        .nav-links li a {
            color: white; /* White text color */
            text-decoration: none; /* Removes underline from links */
            padding: 10px 15px; /* Adds padding around the text for clickable area */
        }

        /* Menu Links hover effect */
        .nav-links li a:hover {
            text-decoration: underline; /* Underline links on hover */
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            header .container {
                flex-direction: column;
                text-align: center;
            }

            .nav-links {
                flex-direction: column;
                gap: 0.5rem;
                width: 100%; /* Full-width on small screens */
                border-radius: 0; /* Remove rounding for mobile */
            }

            #menuSearchBar {
                width: 100%; /* Full-width on small screens */
                margin-bottom: 10px;
            }
        }
/* Menu Links hover effect */
.nav-links li a:hover {
    background-color: black; /* Set background to black on hover */
    color: white; /* Ensure text remains white */
    border-radius: 30px; /* Make the button rounded */
    text-decoration: none; /* Remove underline */
}
  /* Trainers Section Styles */
  .Trainers {
            margin: 20px 0;
            padding: 20px;
            background: #f4f4f4;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .trainer-card {
            display: inline-block;
            width: 250px;
            padding: 15px;
            margin: 10px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .trainer-card img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
        }

        .trainer-card h3 {
            color: #333;
            margin: 10px 0;
        }

        .trainer-card p {
            font-size: 14px;
            color: #666;
        }

        .buy-button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
        }

        .buy-button:hover {
            background-color: #218838;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 50%;
            border-radius: 10px;
            text-align: center;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: black;
        }
    </style>
    <script>
            function searchMenu() {
            let input = document.getElementById('menuSearchBar').value.toLowerCase(); // Updated to use the new ID
            let links = document.querySelectorAll('.nav-links li');
            
            links.forEach(link => {
                let text = link.textContent.toLowerCase();
                if (text.includes(input)) {
                    link.style.display = "block";
                } else {
                    link.style.display = "none";
                }
            });
        }
    </script>
</head>
<body>

<header>
        <div class="container">
            <h1>FitZone Fitness Center</h1>
            
            <nav>
                <!-- Updated ID for the search bar -->
                <input type="text" id="menuSearchBar" onkeyup="searchMenu()" placeholder="Search menu...">
                <ul class="nav-links">
                    <li><a href="HTMLPage1.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="membership.php">Membership</a></li>
                    <li><a href="schedule.php">Schedule</a></li>
                    <li><a href="Facilities.html">Facilities</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="trainers.php">Trainers</a></li>
                    <li><a href="view_feedback.php">Feedback</a></li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a href="login.html">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>


    <div class="container">
        <h2>Trainers at FitZone Fitness Center</h2>

        <?php foreach ($categories as $category => $trainers): ?>
            <div class="Trainers">
                <h3><?= $category ?> Trainers</h3>
                <?php foreach ($trainers as $trainer): ?>
                    <div class="trainer-card">
                        <img src="<?= $trainer['image'] ?>" alt="<?= $trainer['name'] ?>">
                        <h3><?= $trainer['name'] ?></h3>
                        <p class="price">$<?= $trainer['price'] ?>/month</p>
                        <p>Email: <?= $trainer['email'] ?></p>
                        <p>Phone: <?= $trainer['phone'] ?></p>
                        <button class="buy-button" onclick="loginMessage()">Hire</button>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <script>
        function loginMessage() {
    alert("Please log in first to Hire to Trainer!");
}

    </script>

 <footer>
        <p>&copy; 2025  FitZone Fitness Center. All Rights Reserved.</p>
        <nav>
            <ul class="footer-nav">
                <li><a href="#privacy-policy">Privacy Policy</a></li>
                <li><a href="#terms-of-service">Terms of Service</a></li>
            </ul>
        </nav>
    </footer>
    <script>
        function loginMessage() {
            alert("Please log in first to hire a trainer!");
        }
    </script>
</body>
</html>
