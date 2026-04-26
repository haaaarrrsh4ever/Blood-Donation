<?php

// Create connection
$servername = "localhost:3307";
$username = "root";
$password = "";
$database = "blood";

$conn = mysqli_connect($servername, $username, $password, $database);
if (!$conn) {
    die("Connection to database failed: " . mysqli_connect_error());
}

// Form variables
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect values from input fields
    $firstname = $_POST['person'];
    $blood_group = $_POST['blood-group'];
    $email = $_POST['email'];
    $gender = $_POST['Gender'];
    $password = $_POST['lock-closed'];

    // Insert query
    $sql = "INSERT INTO `register` (`firstname`, `blood_group`, `Email`, `Gender`, `password`) 
            VALUES ('$firstname', '$blood_group', '$email', '$gender', '$password')";

    $result = mysqli_query($conn, $sql);


    if (!$result) {
        echo "Data not inserted: " . mysqli_error($conn);
    } else {
        // Redirect to register.html in the register folder
        header("Location: ../bdmsp/register/register.html");
        exit;
    }
}

?>
