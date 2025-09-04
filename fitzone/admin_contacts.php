<?php
include 'db_connect.php'; // Ensure this contains the database connection

// Fetch all contacts from the database
$contacts_query = "SELECT * FROM contacts ORDER BY id DESC";
$contacts_result = $conn->query($contacts_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Management</title>
    <link rel="stylesheet" href="home.css"> 
    <link rel="stylesheet" href="contactt.css"><!-- Linking the CSS file -->
</head>
<body>

<header>
    <h1>Fitzone Fitness Center</h1>
</header>
<h2>Contact Management</h2>
<section>

    
    <table border="1">
   
        <thead>
            <tr>
           
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Subject</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $contacts_result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phonenumber']); ?></td>
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td>
                        <a class="delete-trainer" href="admin_delete_contact.php?id=<?php echo $row['id']; ?>" 
                           onclick="return confirm('Are you sure you want to delete this contact?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</section>

</body>
</html>
