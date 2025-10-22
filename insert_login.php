<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "database1";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function for sanitizing input
function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Get POST data
$firstname = test_input($_POST["firstname"]);
$lastname = test_input($_POST["lastname"]);
$contact = test_input($_POST["contact"]);

// Error flags
$firstNameError = $lastNameError = $contactError = "";

// Validate firstname
if (empty($firstname)) {
    $firstNameError = "First Name field is empty";
} elseif (!preg_match("/^[a-zA-Z\s]+$/", $firstname)) {
    $firstNameError = "Only letters and white space allowed in First Name";
}

// Validate lastname
if (empty($lastname)) {
    $lastNameError = "Last Name field is empty";
} elseif (!preg_match("/^[a-zA-Z\s]+$/", $lastname)) {
    $lastNameError = "Only letters and white space allowed in Last Name";
}

// Validate contact
if (empty($contact)) {
    $contactError = "Contact field is empty";
} elseif (!preg_match("/^[0-9]{10}$/", $contact)) {
    $contactError = "Contact must be exactly 10 digits";
}

// Check if any errors exist
if ($firstNameError === "" && $lastNameError === "" && $contactError === "") {
    $sql = "INSERT INTO employee (firstname, lastname, contact) VALUES ('$firstname', '$lastname', '$contact')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: index.html"); // Redirect on success
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    // Print errors
    echo $firstNameError . "<br>" . $lastNameError . "<br>" . $contactError . "<br>Record not stored";
}

$conn->close();
?>
