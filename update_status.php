<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "waterfall_prj";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['aadhar'])) {
    $aadharToUpdate = $_GET['aadhar'];

    date_default_timezone_set('Asia/Kolkata'); // Set your desired timezone

    $exittime = date("Y-m-d H:i:s"); // Get current date and time

    $sql = "UPDATE Tourbooked SET status = 'exit', exittime = '$exittime' WHERE aadhar = '$aadharToUpdate'";

    if ($conn->query($sql) === TRUE) {
        // Redirect back to the booking details page
        header("Location: booking_details_by_aadhar.php?aadhar=$aadharToUpdate");
        exit();
    } else {
        echo "Error updating status: " . $conn->error;
    }
}

$conn->close();
?>
