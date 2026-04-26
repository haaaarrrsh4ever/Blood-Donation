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
$message = "";  // Variable to store success or error message

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect values of input fields
    $hospital_name = mysqli_real_escape_string($conn, $_POST['person']);
    $blood_group = mysqli_real_escape_string($conn, $_POST['blood-group']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $helpline_number = mysqli_real_escape_string($conn, $_POST['helpline_number']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Insert query
    $sql = "INSERT INTO admin2 (hospital_name, Blood_group, quantity, location, helpline_number, password)
            VALUES ('$hospital_name', '$blood_group', '$quantity', '$location', '$helpline_number', '$password')";

    $result = mysqli_query($conn, $sql);

    // Check if the insertion was successful
    if ($result) {
        $message = "Blood added successfully";
        echo "<script>
                alert('$message');
                window.location.href = 'write.html';
                document.getElementById('addBloodForm').reset();
              </script>";
    } else {
        $message = "Data not inserted: " . mysqli_error($conn);
        echo "<script>alert('$message');</script>";
    }
}

// Close the database connection
mysqli_close($conn);
?>

