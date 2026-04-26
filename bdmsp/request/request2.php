<?php

$conn = mysqli_connect('localhost:3307', 'root', '', 'blood');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requestId = $_POST['id']; // Assuming you are receiving the request ID from the form
    $action = $_POST['action']; // Get the action (approve or reject) from the form
    $password = $_POST['password']; // Get the password from the form

    // Retrieve the admin password for the specific hospital from the "admin" table
    $hospitalName = $_POST['hospital_name']; // Assuming you are receiving the hospital name from the form
    $selectSql = "SELECT password FROM admin2 where hospital_name = ?";
    $stmt = mysqli_prepare($conn, $selectSql);
    mysqli_stmt_bind_param($stmt, "s", $hospitalName);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    $adminPassword = $row['password'];

    // Validate the password
    if ($password === $adminPassword) {
        // Password is correct, continue with the request approval or rejection

        // Retrieve the request details from the "request" table
        $selectSql = "SELECT * FROM request WHERE id = ?";
        $stmt = mysqli_prepare($conn, $selectSql);
        mysqli_stmt_bind_param($stmt, "s", $requestId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);

            // Insert the request action into the "requestsaction" table
            $status = ($action === 'approve') ? 'Approved' : 'Rejected';
            $currentTime = date('Y-m-d H:i:s');
            $validTill = date('Y-m-d', strtotime($currentTime . ' + 2 days'));
            
            $insertSql = "INSERT INTO requestsaction(id, name, email, phone, blood_type, units, hospital_name, message, status, approved_date, valid_till) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt2 = mysqli_prepare($conn, $insertSql);
            mysqli_stmt_bind_param($stmt2, "sssssssssss", $row['id'], $row['name'], $row['email'], $row['phone'], $row['blood_type'], $row['units'], $row['hospital_name'], $row['message'], $status, $currentTime, $validTill);
            
            if (mysqli_stmt_execute($stmt2)) {
                // Delete the request from the "request" table
                $deleteSql = "DELETE FROM request WHERE id = ?";
                $stmt3 = mysqli_prepare($conn, $deleteSql);
                mysqli_stmt_bind_param($stmt3, "s", $requestId);
                if (mysqli_stmt_execute($stmt3)) {
                    if ($action === 'approve') {
                        // Subtract the approved blood units from the quantity column in the "admin2" table
                        $updateSql = "UPDATE admin2 SET quantity = quantity - ? WHERE hospital_name = ?";
                        $stmt4 = mysqli_prepare($conn, $updateSql);
                        mysqli_stmt_bind_param($stmt4, "ss", $row['units'], $row['hospital_name']);
                        if (mysqli_stmt_execute($stmt4)) {
                            echo "<script>alert('Request approved successfully'); window.location.href = ''; </script>";
                        } else {
                            echo "Error updating quantity: " . mysqli_error($conn);
                        }
                    } else {
                        echo "<script>alert('Request $action successfully'); window.location.href = ''; </script>";
                    }
                } else {
                    echo "Error deleting request: " . mysqli_error($conn);
                }
            } else {
                echo "Error inserting request action: " . mysqli_error($conn);
            }
        } else {
            echo "Request not found";
        }

        mysqli_close($conn);
    } else {
        echo "<script>alert('Invalid password'); window.location.href = ''; </script>";
    }

} else {
    $sql = "SELECT * FROM request";
    $result = mysqli_query($conn, $sql);

    echo "<center><br><br>";
    echo "<strong><h2>Blood Requests</strong></h2><br><br>";
    echo "<table>";
    echo "<tr>";
    echo "<th>Name</th>";
    echo "<th>Email</th>";
    echo "<th>Phone</th>";
    echo "<th>Blood Type</th>";
    echo "<th>Blood Units</th>";
    echo "<th>Hospital Name</th>";
    echo "<th>Message</th>";
    echo "<th>Action</th>"; // New column for radio buttons
    echo "<th>Password</th>"; // New column for password input
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["phone"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["blood_type"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["units"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["hospital_name"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["message"]) . "</td>";
            echo "<td>";
            echo "<form method='post' action=''>";
            echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
            echo "<input type='hidden' name='hospital_name' value='" . $row["hospital_name"] . "'>";
            echo "<input type='radio' name='action' value='approve' required> Approve";
            //echo "&nbsp &nbsp";
            echo "<br>";
            echo "<input type='radio' name='action' value='reject' required><br> Reject";
            echo "</td>";
            echo "<td>";
            echo "<input type='password' name='password' required>"; 
            echo "<br><br>";
            echo "<input type='submit' value='Submit'>";
            echo "</form>";
            echo "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='8'>No requests found</td></tr>";
    }
    echo "</table>";
    mysqli_close($conn);
}
?>



            
            <html>
            <head>
                <meta charset="UTF-8">
                <title>data read</title>
                <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
                <style>
                    body {
                        font: @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,200;0,300;0,500;0,700;0,800;1,400;1,600&display=swap'); 
                    }
                    .wrapper {
                    width: 360px;
                    padding: 20px;
                }

                table {
                    border-collapse: collapse;
                    width: 100%;
                    padding: 1000px;
                }

                th,
                td {
                    text-align: center;
                    padding: 30px;
                   
                    
                }
 

                tr:nth-child(even) {
                    background-color: #f2f2f2;
                }

                th {
                    background-color: rgb(233, 12, 12);
                    color: white;
                }

           



            </style>


