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
  background-color: #fff;
  border-radius: 8px;
  box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}

th, td {
  padding: 10px;
  text-align: left;
  border-bottom: 1px solid #ccc;
}

th {
  background-color: #f0f0f0;
}

.exit-button {
  background-color: #ff6347;
  color: white;
  border: none;
  padding: 5px 10px;
  border-radius: 4px;
  cursor: pointer;
}

/* Additional styling to match Booking page */
.container h2 {
  text-align: center;
  margin-bottom: 20px;
}

.container form {
  text-align: center;
}

.container form label {
  display: block;
  margin-top: 15px;
  font-weight: bold;
  color: #333;
}

.container form input[type="text"],
.container form input[type="tel"],
.container form input[type="date"],
.container form textarea {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
  margin-top: 5px;
}

.container form button[type="submit"] {
  background-color: #007bff;
  color: #fff;
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  transition: background-color 0.3s ease;
  margin-top: 20px;
}

.container form button[type="submit"]:hover {
  background-color: #0056b3;
}
/* Your existing styles */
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

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}

th, td {
  padding: 10px;
  text-align: left;
  border-bottom: 1px solid #ccc;
}

th {
  background-color: #f0f0f0;
}

.exit-button {
  background-color: #ff6347;
  color: white;
  border: none;
  padding: 5px 10px;
  border-radius: 4px;
  cursor: pointer;
}

/* Video background styles */
.video-background {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: -1;
  overflow: hidden;
}
    .container h1 {
      text-align: center;
      margin-top: 0;
.video-background video {
  width: 100%;
  height: auto;
  object-fit: cover;
}

  </style>
</head>
<body>
  <div class="video-background">
    <video autoplay loop muted>
      <source src="waterfall.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
  </div>
  <div class="container">
      <h1>Your Records of Visiting Waterfalls</h1>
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
          $aadharToFetch = $_GET['aadhar'];

          $sql = "SELECT * FROM Tourbooked WHERE aadhar = '$aadharToFetch'";
          $result = $conn->query($sql);

          if ($result->num_rows > 0) {
              echo '<table>';
              echo '<tr><th>Destination</th><th>Name</th><th>Surname</th><th>Phone</th><th>Date of Birth</th><th>Address</th><th>Aadhar</th><th>Status</th><th>Action</th></tr>';

              while ($row = $result->fetch_assoc()) {
                  echo '<tr>';
                  echo '<td>' . $row['destination'] . '</td>';
                  echo '<td>' . $row['name'] . '</td>';
                  echo '<td>' . $row['surname'] . '</td>';
                  echo '<td>' . $row['phone'] . '</td>';
                  echo '<td>' . $row['date_of_birth'] . '</td>';
                  echo '<td>' . $row['address'] . '</td>';
                  echo '<td>' . $row['aadhar'] . '</td>';
                  echo '<td>' . $row['status'] . '</td>'; // Add this line to display the status
                  echo '<td><button class="exit-button" onclick="updateStatus(\'' . $row['aadhar'] . '\')">Exit</button></td>';
                  echo '</tr>';
              }

              echo '</table>';
          } else {
              echo 'No booking details found for the given Aadhar number.';
          }
      }
      $conn->close();
    ?>
    <script>
      function updateStatus(aadhar) {
          if (confirm("Are you sure you want to exit?")) {
              window.location.href = "update_status.php?aadhar=" + aadhar;
          }
      }
    </script>
  </div>
</body>
</html>