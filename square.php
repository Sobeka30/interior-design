<?php
// ---------- Database Configuration ----------
$servername = "localhost";
$username = "root";      // Change if needed
$password = "";          // Change if needed
$dbname = "database1";

// ---------- Connect to MySQL ----------
$conn = new mysqli($servername, $username, $password);

// ---------- Check Connection ----------
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// ---------- Create Database ----------
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

// ---------- Create Table if not exists ----------
$table_sql = "CREATE TABLE IF NOT EXISTS customize (
  id INT AUTO_INCREMENT PRIMARY KEY,
  color VARCHAR(50) NOT NULL,
  material VARCHAR(50) NOT NULL,
  sqft INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($table_sql);

// ---------- Handle Form Submission ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $color = $_POST['color'] ?? '';
  $material = $_POST['material'] ?? '';
  $sqft = isset($_POST['sqft']) ? intval($_POST['sqft']) : 0;

  if ($color && $material && $sqft > 0) {
    $stmt = $conn->prepare("INSERT INTO customize (color, material, sqft) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $color, $material, $sqft);

    if ($stmt->execute()) {
      header("Location: our_team.html");
    } else {
      echo "Error: " . $stmt->error;
    }

    $stmt->close();
  } else {
    echo "Error: Please provide all required fields (color, material, sqft).";
  }
} else {
  echo "Invalid request method.";
}

$conn->close();
?>
