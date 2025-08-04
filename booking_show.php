<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking Details</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 800px;
      margin: 20px auto;
      padding: 20px;
      background-color: rgba(255, 255, 255, 0.9);
      border-radius: 8px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    }

    .container h2 {
      text-align: center;
      margin-top: 0;
      color: #333;
    }

    .container p {
      margin: 5px 0;
      color: #555;
    }

    .back-button {
      display: inline-block;
      background-color: #007bff;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      margin-top: 20px;
      text-decoration: none;
    }

    .back-button:hover {
      background-color: #0056b3;
    }

    .back-button:focus {
      outline: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "waterfall_prj";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }

    if (isset($_GET["id"])) {
      $id = $_GET["id"];

      $sql = "SELECT * FROM Tourbooked WHERE id = '$id'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo "<h2>Booking Details for ID: " . $row["id"] . "</h2>";
        echo "<p>Name: " . $row["name"] . " " . $row["surname"] . "</p>";
        echo "<p>Phone: " . $row["phone"] . "</p>";
        echo "<p>Date of Birth: " . $row["date_of_birth"] . "</p>";
        echo "<p>Address: " . $row["address"] . "</p>";
        echo "<p>Destination: " . $row["destination"] . "</p>";
        echo "<p>Aadhar: " . $row["aadhar"] . "</p>";
        echo "<p>Booking Type: " . $row["bookingtype"] . "</p>";
      } else {
        echo "<p>No booking details found for the given ID.</p>";
      }
    }

    $conn->close();
    ?>

    <a class="back-button" href="index.php">Back to Home Page</a>
  </div>
</body>
</html>
