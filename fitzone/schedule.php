<?php
include 'db_connect.php';
$result = $conn->query("SELECT * FROM schedule");
?>
<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title>FitZone Gym Schedule</title>
    <link rel="stylesheet" href="schedule1.css" />
    <link rel="stylesheet" href="membership.css" />
    <link rel="stylesheet" href="schedule.css" />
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

<div class="schedule-container">
    <h2 class="schedule-title">FitZone Gym Weekly Schedule</h2>
    <table class="schedule-table">
        <thead>
            <tr>
                <th>Day</th>
                <th>Morning</th>
                <th>Afternoon</th>
                <th>Evening</th>
                <th>Option</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['day'] ?></td>
                    <td><?= $row['morning'] ?></td>
                    <td><?= $row['afternoon'] ?></td>
                    <td><?= $row['evening'] ?></td>
                    <td><button class="buy-button" onclick="loginMessage()">Try</button></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<script>
        function loginMessage() {
    alert("Please log in first to Try to Schedule!");
}

    </script>

    <footer>
        <p>&copy;  2025  FitZone Fitness Center. All Rights Reserved.</p>
        <nav>
            <ul class="footer-nav">
                <li><a href="#privacy-policy">Privacy Policy</a></li>
                <li><a href="#terms-of-service">Terms of Service</a></li>
            </ul>
        </nav>
    </footer>

</body>
</html>