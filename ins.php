<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "database1";

// Database connection
$conn = new mysqli("localhost", "root", "", "database1");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// --- Handle AJAX event fetch ---
if (isset($_GET['action']) && $_GET['action'] == 'getEvents') {
  $query = "SELECT DATE(appointment_date) AS appointment_date, COUNT(*) as booked 
            FROM appointments 
            GROUP BY DATE(appointment_date)";
  $result = $conn->query($query);

  $events = [];

  while ($row = $result->fetch_assoc()) {
    $booked = (int)$row['booked'];
    $color = '';

    // Assign colors based on number of bookings
    if ($booked <= 2) {
      $color = 'green';
    } elseif ($booked <= 4) {
      $color = 'orange';
    } else {
      $color = 'red';
    }

    $events[] = [
      "title" => $booked . " Booked",
      "start" => $row['appointment_date'],
      "color" => $color,
      "extendedProps" => ["booked" => $booked]
    ];
  }

  header('Content-Type: application/json');
  echo json_encode($events);
  exit;
}

// --- Handle form submission ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Sanitize and collect inputs
  $firstname = $conn->real_escape_string($_POST['firstname']);
  $email = $conn->real_escape_string($_POST['email']);
  $address1 = $conn->real_escape_string($_POST['address1']);
  $city = $conn->real_escape_string($_POST['city']);
  $state_name = $conn->real_escape_string($_POST['state_name']);
  $zip = $conn->real_escape_string($_POST['zip']);
  $card_name = $conn->real_escape_string($_POST['cardname']);
  $card_number = $conn->real_escape_string($_POST['cardnumber']);
  $exp_month = $conn->real_escape_string($_POST['expmonth']);
  $exp_year = $conn->real_escape_string($_POST['expyear']);
  $expert = $conn->real_escape_string($_POST['expert']);
  
  $cvv = $conn->real_escape_string($_POST['cvv']);
  $appointment_date = $conn->real_escape_string($_POST['appointment_date']);

  // Check if max 4 appointments already exist on that date
  $check_query = "SELECT COUNT(*) AS total FROM appointments WHERE appointment_date = '$appointment_date'";
  $check_result = $conn->query($check_query);
  $row = $check_result->fetch_assoc();

//   if ($row['total'] >= 4) {
//     echo '<script>alert("Sorry, $expert is fully booked. Please choose another date."); window.history.back();</script>';
//     exit;
//   }

  if ($row['total'] >= 4) {
    echo "<script>alert('Sorry, $expert is fully booked on this date. Please choose another expert or date.'); window.history.back();</script>";
    exit;
  }
  

  // Insert into database
  $sql = "INSERT INTO appointments 
    (firstname, email, address1, city, state_name, zip, card_name, card_number, exp_month, exp_year, cvv, appointment_date,expert) 
    VALUES 
    ('$firstname', '$email', '$address1', '$city', '$state_name', '$zip', '$card_name', '$card_number', '$exp_month', '$exp_year', '$cvv', '$appointment_date','$expert')";

  if ($conn->query($sql) === TRUE) {
    header("Location: out.html"); // Redirect to success page
    exit();
  } else {
    echo '<script>alert("Error: ' . $conn->error . '");</script>';
  }
}

$conn->close();
?>


