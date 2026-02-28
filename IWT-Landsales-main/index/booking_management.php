<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "land_sales";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission for booking and CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['book'])) {
        $buyer_name = $_POST['buyer_name'];
        $buyer_email = $_POST['buyer_email'];
        $land_id = $_POST['land_id'];
        $booking_date = $_POST['booking_date'];

        $sql = "INSERT INTO bookings (buyer_name, buyer_email, land_id, booking_date) 
                VALUES ('$buyer_name', '$buyer_email', '$land_id', '$booking_date')";
        $conn->query($sql);
    }

    // Handle deletion
    if (isset($_POST['delete_booking'])) {
        $booking_id = $_POST['booking_id'];
        $sql = "DELETE FROM bookings WHERE id='$booking_id'";
        $conn->query($sql);
    }
}

// Fetch land details for dropdown selection
$sql_lands = "SELECT * FROM lands";
$result_lands = $conn->query($sql_lands);
$lands = [];
while ($row = $result_lands->fetch_assoc()) {
    $lands[] = $row;
}

// Fetch bookings
$sql_bookings = "SELECT bookings.*, lands.land_name FROM bookings 
                 JOIN lands ON bookings.land_id = lands.id";
$result_bookings = $conn->query($sql_bookings);
$bookings = [];
while ($row = $result_bookings->fetch_assoc()) {
    $bookings[] = $row;
}

// Pass the data as JSON for use in the HTML file
echo json_encode(['lands' => $lands, 'bookings' => $bookings]);
?>