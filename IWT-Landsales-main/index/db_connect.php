<?php
$servername = "localhost";  // Server name, usually 'localhost' in local development
$username = "root";         // Database username, 'root' for local development
$password = "";             // Database password, empty by default for local development
$dbname = "your_database_name";  // Replace with your actual database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>