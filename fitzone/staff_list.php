<?php
include 'db.php';

$result = $conn->query("SELECT id, name, email, phone FROM staff");

echo "<table border='1'>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Actions</th>
</tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
    <td>" . $row['id'] . "</td>
    <td>" . $row['name'] . "</td>
    <td>" . $row['email'] . "</td>
    <td>" . $row['phone'] . "</td>
    <td>
        <a href='update_staff.php?id=" . $row['id'] . "'>Edit</a> | 
        <a href='delete_staff.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\")'>Delete</a>
    </td>
    </tr>";
}

echo "</table>";
?>
