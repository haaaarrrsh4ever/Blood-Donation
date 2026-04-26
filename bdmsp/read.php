<?php
$conn = mysqli_connect('localhost:3307', 'root', '', 'blood');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$uniqueColumnName = 'hospital_name'; // Change this to the unique column in your admin2 table

if (isset($_POST['update'])) {
    // Get the unique identifier and updated quantity
    $uniqueIdentifier = $_POST['update_id'];
    $updatedQuantity = $_POST['updated_quantity'];
    $password = $_POST['password'];

    // Retrieve the password from the database for the corresponding row
    $passwordSql = "SELECT password FROM admin2 WHERE $uniqueColumnName = ?";
    $stmt = mysqli_prepare($conn, $passwordSql);
    mysqli_stmt_bind_param($stmt, "s", $uniqueIdentifier);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    $storedPassword = $row['password'];

    if ($password === $storedPassword) {
        // If password authentication successful
        $sql = "UPDATE admin2 SET quantity=? WHERE $uniqueColumnName = ?";
        $stmt2 = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt2, "ss", $updatedQuantity, $uniqueIdentifier);
        
        // Execute the query
        if (mysqli_stmt_execute($stmt2)) {
            echo "";
        } else {
            echo "Error updating record: " . mysqli_error($conn);
        }
    } else {
        echo "Password authentication failed.";
    }
}

$sql = "SELECT * FROM admin2";
$result = mysqli_query($conn, $sql);

echo "<center><br><br>";
echo "<strong><h2>Blood Details</strong></h2><br><br>";
echo "<table>";
echo "<tr>";
echo "<th>Hospital Name</th>";
echo "<th>Blood Group</th>";
echo "<th>Quantity</th>";
echo "<th>Location</th>";
echo "<th>Update Quantity</th>";

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row["hospital_name"] . "</td>";
        echo "<td>" . $row["Blood_group"] . "</td>";
        echo "<td>" . $row["quantity"] . "</td>";
        echo "<td>" . $row["location"] . "</td>";
        echo "<td>";
        echo "<form method='post' action=''>";
        echo "<input type='hidden' name='update_id' value='" . $row[$uniqueColumnName] . "'>";
        echo "<input type='number' name='updated_quantity' value='" . $row['quantity'] . "' min='0'>";
        echo "<input type='password' name='password' placeholder='Password' required>"; // Password input field
        echo "<button type='submit' name='update' class='btn btn-primary'>Update</button>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='7'>No records found.</td></tr>";
}
echo "</table>";
mysqli_close($conn);
?>



<html>
<head>
    <meta charset="UTF-8">
    <title>data read</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body{ font:  @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,200;0,300;0,500;0,700;0,800;1,400;1,600&display=swap'); }
        .wrapper{ width: 360px; padding: 20px; }
         table{ border-collapse : collapse; width:100%; padding:1000px;  } 
         th,td{text-align:center; padding:30px; } 
         tr:nth-child(even){background-color:#f2f2f2;}
         th{background-color:rgb(233, 12, 12); color:white;} 
</style>
</head>
<body>
  </body>
  </html>