<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "waterfall_prj";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT DATE(applied_time) AS date, COUNT(*) AS count FROM Tourbooked GROUP BY DATE(applied_time)";
$result = $conn->query($sql);

$userCounts = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $userCounts[] = array(
            "date" => $row["date"],
            "count" => (int) $row["count"],
        );
    }
    $response = array("success" => true, "userCounts" => $userCounts);
} else {
    $response = array("success" => false);
}

$conn->close();

header("Content-Type: application/json");
echo json_encode($response);
?>
