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

// Fetching data
$firstname = $lastname = $description = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = test_input($_POST["firstname"]);
    $lastname = test_input($_POST["lastname"]);
    $description = test_input($_POST["description"]);

    // Validations
    $firstNameError = $lastNameError = $descriptionError = "";

    if (empty($firstname)) {
        $firstNameError = "First Name field is empty";
    } else {
        if (!preg_match("/^[a-zA-Z ]*$/", subject: $firstname)) {
            $firstNameError = "Only letters and white spaces allowed";
        }
    }

    if (empty($lastname)) {
        $lastNameError = "Last Name field is empty";
    } else {
        if (!preg_match("/^[a-zA-Z ]*$/", subject: $lastname)) {
            $lastNameError = "Only letters and white spaces allowed";
        }
    }

    if (empty($description)) {
        $descriptionError = "Description field is empty";
    }

    // Insert data if no errors
    if ($firstNameError === "" && $lastNameError === "" && $descriptionError === "") {
        // Prepared statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO contact (firstname, lastname, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $firstname, $lastname, $description);

        if ($stmt->execute()) {
            header("Location: thank.html");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
        
        $stmt->close();
    } else {
        echo $firstNameError . "<br>" . $lastNameError . "<br>" . $descriptionError . "<br>Record not stored";
    }
}

// Function to sanitize input
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$conn->close();

?>
