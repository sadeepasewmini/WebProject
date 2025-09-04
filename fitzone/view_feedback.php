<?php
// Database connection settings
$host = "localhost";
$username = "root"; // Use your database username
$password = "";     // Use your database password
$database = "fitzone";

$conn = new mysqli($host, $username, $password, $database);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all feedback from the feedbacks table
$sql = "SELECT name, email, feedback, created_at FROM feedbacks ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="view feedback.css">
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
    
    <title>View Feedback | FitZone Fitness Center</title>
    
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




    <!-- Feedback Display Section -->
    <section class="feedback-display-section">
        <h2>Recent Feedback</h2>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='feedback-item'>";
                echo "<h3>" . htmlspecialchars($row['name']) . " (" . htmlspecialchars($row['email']) . ")</h3>";
                echo "<p>" . nl2br(htmlspecialchars($row['feedback'])) . "</p>";
                echo "<small>Submitted on: " . $row['created_at'] . "</small>";
                echo "</div>";
            }
        } else {
            echo "<p>No feedback available.</p>";
        }
        ?>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025  FitZone Fitness Center. All Rights Reserved.</p>
        <nav>
            <ul class="footer-nav">
                <li><a href="#privacy-policy">Privacy Policy</a></li>
                <li><a href="#terms-of-service">Terms of Service</a></li>
            </ul>
        </nav>
    </footer>
</div>
</body>
</html>

<?php
// Close the connection
$conn->close();
?>
