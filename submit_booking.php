<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "waterfall_prj";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $destination = $_POST["destination"];
    $bookingtype = $_POST['bookingtype'];
    $name = $_POST["name"];
    $surname = $_POST["surname"];
    $phone = $_POST["phone"];
    $dateOfBirth = $_POST["date_of_birth"];
    $address = $_POST["address"];
    $aadhar = $_POST["aadhar"];
    //$appliedTime = $_POST["applied_time"]; // Get the applied time from the hidden field
    
    // Set your desired timezone
    $sql = "INSERT INTO Tourbooked (destination, name, surname, phone, date_of_birth, address, aadhar, bookingtype,status)
            VALUES ('$destination', '$name', '$surname', '$phone', '$dateOfBirth', '$address', '$aadhar', '$bookingtype','Applied')";

if ($conn->query($sql) === TRUE) {
    // Get the ID of the last inserted row
    $lastInsertId = $conn->insert_id;

    // Redirect to the booking details page with the specific ID
    header("Location: booking_show.php?id=$lastInsertId");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
}

$conn->close();
?>
