<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Second Page</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: #000;
      overflow: hidden;
    }

    video {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -1;
    }

    .table-container {
      display: none;
      padding: 20px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
      background-color: rgba(255, 255, 255, 0.9);
      margin: 20px;
      width: 80%; /* Set the width of the table container */
      max-width: 800px; /* Set a maximum width */
    }

    .visible {
      display: block;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th, td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ccc;
    }

    th {
      background-color: #f0f0f0;
    }
    .book-now-button {
      background-color: #ff0000; /* Red color */
      color: #fff;
      border: none;
      padding: 5px 10px;
      cursor: pointer;
    }
    .book-now-button:hover {
      background-color: #cc0000; /* Darker red on hover */
    }
  </style
  </style>
</head>
<body>
  <video autoplay loop muted>
    <source src="waterfall.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>

  <?php
  $tableParam = $_GET["table"] ?? "";
  $servername = "localhost";
  $username = "root";
  $password = "";
  $dbname = "waterfall_prj";

  // Create connection
  $conn = new mysqli($servername, $username, $password, $dbname);

  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  $tableNames = array(
    "andaman_nicobar",
    "andhra_pradesh",
    "arunachal_pradesh",
    "assam",
    "bihar",
    "chandigarh",
    "chhattisgarh",
    "dadra_and_nagar_haveli",
    "delhi",
    "goa",
    "gujarat",
    "haryana",
    "himachal_pradesh",
    "jammu_and_kashmir",
    "jharkhand",
    "karnataka",
    "kerala",
    "ladakh",
    "lakshadweep",
    "madhya_pradesh",
    "maharashtra",
    "manipur",
    "meghalaya",
    "mizoram",
    "nagaland",
    "odisha",
    "puducherry",
    "punjab",
    "rajasthan",
    "sikkim",
    "tamil_nadu",
    "telangana",
    "tripura",
    "uttar_pradesh",
    "uttarakhand",
    "west_bengal"
  );

  foreach ($tableNames as $tableName) {
    $displayStyle = ($tableName === $tableParam) ? "block" : "none";
  ?>
    <div class="table-container" id="<?= $tableName ?>" style="display: <?= $displayStyle ?>">
      <table border="1">
        <thead>
          <tr>
            <th>Waterfalls</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT value FROM $tableName";
          $result = $conn->query($sql);
  
          if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td class='clickable-cell'>" . $row["value"] . "</td>";
              echo "<td><button class='book-now-button'>Book Now</button></td>";
              echo "</tr>";
            }
          } else {
            echo "<tr><td colspan='2'>No data found</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  <?php
  }

  $conn->close();
  ?>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const clickableCells = document.querySelectorAll(".clickable-cell");
    const bookNowButtons = document.querySelectorAll(".book-now-button");
    
    clickableCells.forEach(cell => {
      cell.addEventListener("click", () => {
        const destination = encodeURIComponent(cell.textContent.trim());
        const googleMapsLink = `https://www.google.com/maps/dir/?api=1&origin=Current%20Location&destination=${destination}`;
        window.open(googleMapsLink, "_blank");
      });
    });

    bookNowButtons.forEach(button => {
      button.addEventListener("click", event => {
        event.stopPropagation(); // Prevent the cell click event from firing
        const destination = encodeURIComponent(
          event.target.parentElement.previousElementSibling.textContent.trim()
        );
        window.location.href = `booking.php?destination=${destination}`;
      });
    });
  });
</script>
</body>
</html>