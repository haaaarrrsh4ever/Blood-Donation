<?php
// Create connection
$servername = "localhost:3307";
$username = "root";
$password = "";
$database = "blood";

$conn = mysqli_connect($servername, $username, $password, $database);
if (!$conn) {
    die("Connection to the database failed: " . mysqli_connect_error());
}

// Initialize message variable
$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate form data
    $fullName = mysqli_real_escape_string($conn, $_POST['fullName']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $bloodType = mysqli_real_escape_string($conn, $_POST['bloodType']);
    $units = mysqli_real_escape_string($conn, $_POST['units']);
    $hospital_name = mysqli_real_escape_string($conn, $_POST['hospital_name']);
    $messageText = mysqli_real_escape_string($conn, $_POST['Message']);

    // Insert data into the database using prepared statement
    $stmt = mysqli_prepare($conn, "INSERT INTO `request` (`name`, `email`, `phone`, `blood_type`, `hospital_name`, `message`, `units`) VALUES (?, ?, ?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "ssssssi", $fullName, $email, $phone, $bloodType, $hospital_name, $messageText, $units);

    // Execute the statement
    if (mysqli_stmt_execute($stmt)) {
        $message = "Success! Your request has been submitted.";
        // Additional logic for displaying an animation or message on the same page
        echo "<script>
                alert('$message');
                window.location.href = 'request.html'; // You can redirect to the same page or any other page
              </script>";
        exit();
    } else {
        if (mysqli_errno($conn) == 1062) {
            $message = "Duplicate entry for primary key. Please try again.";
        } else {
            $message = "Error: Data insertion failed.";
            // Log detailed error to server log
            error_log("Error: " . mysqli_stmt_error($stmt));
        }
    }

    // Close the prepared statement
    mysqli_stmt_close($stmt);
}

// Close the database connection
mysqli_close($conn);
?>
