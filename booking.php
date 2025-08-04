<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking Page</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: #000;
      overflow: hidden;
      font-family: Arial, sans-serif;
    }

    video {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -1;
    }

    .booking-container {
      max-width: 400px;
      margin: 0 auto;
      padding: 20px 40px;
      background-color: rgba(255, 255, 255, 0.9);
      border-radius: 8px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    }

    .form-box {
      border: 1px solid #ccc;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 20px;
    }

    .form-box label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
      color: #333;
    }

    input[type="text"],
    input[type="tel"],
    input[type="date"],
    textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
      margin-top: 5px;
    }

    button[type="submit"] {
      background-color: #007bff;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      margin-top: 20px;
    }

    button[type="submit"]:hover {
      background-color: #0056b3;
    }

    /* Additional Styles */
    .book-button {
      background-color: red;
    }
  </style>
  <script>
    function showBookingSubmitted() {
      alert("Booking submitted");
    }
  </script>
</head>
<body>
  <video autoplay loop muted>
    <source src="waterfall.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
  
  <div class="booking-container">
    <h2>Booking Form</h2>

    <form action="submit_booking.php" method="post">
      <input type="hidden" name="destination" value="<?php echo $_GET['destination']; ?>">
      <input type="hidden" name="bookingtype" value="pre_booked"> <!-- Hidden field for bookingtype -->
      
      <label for="name">Name:</label>
      <input type="text" id="name" name="name" required><br>

      <label for="surname">Surname:</label>
      <input type="text" id="surname" name="surname" required><br>

      <label for="phone">Phone Number:</label>
      <input type="tel" id="phone" name="phone" required><br>

      <label for="date_of_birth">Date of Birth:</label>
      <input type="date" id="date_of_birth" name="date_of_birth" required><br>

      <label for="address">Address:</label>
      <textarea id="address" name="address" rows="4" required></textarea><br>

      <label for="aadhar">Aadhar Number:</label>
      <input type="text" id="aadhar" name="aadhar" required><br>

      <input type="hidden" name="applied_time" value="<?php echo date('Y-m-d H:i:s'); ?>"> <!-- Hidden field for applied time -->
      <button type="submit" class="book-button" onclick="showBookingSubmitted()">Submit Booking</button>
    </form>
  </div>
</body>
</html>
