<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Bookings</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background: url('waterfall.mp4') no-repeat center center fixed;
      background-size: cover;
      overflow: hidden;
    }

    .content {
      background-color: rgba(255, 255, 255, 0.7); /* Add a semi-transparent white background for readability */
      padding: 20px;
      border-radius: 10px;
      margin: 20px;
    }

    h2 {
      text-align: center;
      color: #333;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th, td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #333;
      color: white;
    }

    tr:hover {
      background-color: #f5f5f5; /* Add a hover effect for table rows */
    }
  </style>
</head>
<body>
  <div class="content">
    <h2>Booking Details</h2>

    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "waterfall_prj";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM Tourbooked";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo '<table>';
        echo '<tr><th>Destination</th><th>Name</th><th>Surname</th><th>Phone</th><th>Date of Birth</th><th>Address</th><th>Aadhar</th></tr>';

        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . $row['destination'] . '</td>';
            echo '<td>' . $row['name'] . '</td>';
            echo '<td>' . $row['surname'] . '</td>';
            echo '<td>' . $row['phone'] . '</td>';
            echo '<td>' . $row['date_of_birth'] . '</td>';
            echo '<td>' . $row['address'] . '</td>';
            echo '<td>' . $row['aadhar'] . '</td>';
            echo '</tr>';
        }

        echo '</table>';
    } else {
        echo 'No booking details found.';
    }

    $conn->close();
    ?>
  </div>
</body>
</html>
