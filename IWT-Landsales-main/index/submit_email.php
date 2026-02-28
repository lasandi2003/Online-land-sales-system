<?php
// Include the database connection file
include 'db_connect.php';  // Assuming you have a db_connect.php file to establish the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the email from the form input
    $email = $_POST['email'];

    // Prepare SQL query to insert the email into the database
    $sql = "INSERT INTO emails (email) VALUES ('$email')";

    // Execute the query and check if the insertion was successful
    if (mysqli_query($conn, $sql)) {
        echo "Email successfully subscribed!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

// Retrieve all emails from the database
$sql = "SELECT * FROM emails";
$result = mysqli_query($conn, $sql);
?>

<!-- Display all subscribed emails in a table -->
<table border="1">
    <tr>
        <th>ID</th>
        <th>Email</th>
    </tr>

    <?php
    // Check if there are any results and display them in the table
    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr><td>" . $row['id'] . "</td><td>" . $row['email'] . "</td></tr>";
        }
    } else {
        echo "<tr><td colspan='2'>No emails found</td></tr>";
    }
    ?>
</table>