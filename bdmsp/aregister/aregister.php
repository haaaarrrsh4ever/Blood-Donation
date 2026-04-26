<?php

// Create connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "blood";

$conn = mysqli_connect($servername, $username, $password, $database);
if (!$conn) {
    die("Connection to database failed: " . mysqli_connect_error());
}

// Form variables
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect value of input fields
    $username = $_POST['person'];
    $Email = $_POST['email'];
    $password = $_POST['lock-closed'];
    $hospital_name = $_POST['hospital_name'];
    
    // Insert query
    $sql = "INSERT INTO `admin` (`username`, `email`, `password`, `hospital_name`) VALUES ('$username', '$Email', '$password', '$hospital_name')";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo "Error: " . mysqli_error($conn);
    } else {
        // Get the auto-increment ID
        $lastInsertedId = mysqli_insert_id($conn);
        echo "registerd successfully" ;
    }
}

?>
