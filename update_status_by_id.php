<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "waterfall_prj";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $idToUpdate = $_GET['id'];

    date_default_timezone_set('Asia/Kolkata'); // Set your desired timezone
    // Update status to "exit" and set exittime to current date and time
    $currentDateTime = date("Y-m-d H:i:s");
    $sql = "UPDATE Tourbooked SET status = 'exit', exittime = '$currentDateTime' WHERE id = '$idToUpdate'";

    if ($conn->query($sql) === TRUE) {
        echo "Status updated successfully.";
    } else {
        echo "Error updating status: " . $conn->error;
    }
}

$conn->close();
?>
