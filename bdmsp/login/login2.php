<?php
session_start();

$email = $_POST['email'];
$password = $_POST['password'];

// Database connection
$con = new mysqli("localhost:3307", "root", "", "blood");
if ($con->connect_error) {
    die("Failed to connect: " . $con->connect_error);
} else {
    $stmt = $con->prepare("SELECT * FROM register WHERE Email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt_result = $stmt->get_result();
    if ($stmt_result->num_rows > 0) {
        $data = $stmt_result->fetch_assoc();
        if ($data['password'] === $password) {
            // Store user email in session
            $_SESSION['email'] = $email;
            header("location: ../home.html");
            exit(); // Exit after redirecting to home.html
        } else {
            header("location: ./login.html");
            exit();
        }
    } else {
        header("location: ./login.html");
        exit();
    }
}
?>
