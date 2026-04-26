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
    // Collect values of input fields
    $hospital_name = mysqli_real_escape_string($conn, $_POST['person']);
    $blood_group = mysqli_real_escape_string($conn, $_POST['blood-group']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    // Corrected variable name here (removed $ sign)
    $helpline_number = mysqli_real_escape_string($conn, $_POST['helpline_number']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Insert query
    $sql = "INSERT INTO admin2 (hospital_name, Blood_group, quantity, location, helpline_number, password)
            VALUES ('$hospital_name', '$blood_group', '$quantity', '$location', '$helpline_number', '$password')";

    $result = mysqli_query($conn, $sql);

    // Check if the insertion was successful
    if ($result) {
        echo "<script>alert('Blood added successfully');</script>";
    } else {
        echo "Data not inserted: " . mysqli_error($conn);
    }
}

// Close the database connection
mysqli_close($conn);
?>

<?php
$conn = mysqli_connect('localhost:3307', 'root', '', 'blood');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM requestsaction";
$result = mysqli_query($conn, $sql);

// for deleting the record
if (isset($_POST['delete'])) {
    $id = $_POST['delete_id'];
    $sql = "DELETE FROM requestsaction WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo "";
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}

echo "<center><br><br>";
echo "<strong><h2>Blood Request Status</strong></h2><br><br>";
echo "<table>";
echo "<tr>";
echo "<th>Name</th>";
echo "<th>Email</th>";
echo "<th>Phone No</th>";
echo "<th>Blood Type</th>";
echo "<th>Blood Units</th>";
echo "<th>Hospital Name</th>";
echo "<th>Message</th>";
echo "<th>Status</th>";
echo "<th>Approved Date</th>"; // New column for approved date
echo "<th>Request Valid Till</th>"; // New column for valid till date
echo "<th>Delete</th>"; // New column for delete button
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row["name"] . "</td>";
        echo "<td>" . $row["email"] . "</td>";
        echo "<td>" . $row["phone"] . "</td>";
        echo "<td>" . $row["blood_type"] . "</td>";
        echo "<td>" . $row["units"] . "</td>";
        echo "<td>" . $row["hospital_name"] . "</td>";
        echo "<td>" . $row["message"] . "</td>";
        echo "<td>" . $row["status"] . "</td>";
        echo "<td>" . $row["valid_till"] . "</td>";
        echo "<td>" . $row["approved_date"] . "</td>"; // Display approved date
       // echo "<td>" . $row["valid_till"] . "</td>"; // Display valid till date
        echo "<td>";
        echo "<form method='post' action=''>";
        echo "<input type='hidden' name='delete_id' value='" . $row['id'] . "'>";
        echo "<button type='submit' name='delete' class='btn btn-danger'>Delete</button>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='10'>No requests found</td></tr>";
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
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,200;0,300;0,500;0,700;0,800;1,400;1,600&display=swap'); 

.wrapper {
  width: 360px;
  padding: 20px;
}

table {
  border-collapse: collapse;
  width: 100%;
  padding: 40px;
}

th,
td {
  text-align: center;
  padding: 30px;
  width: 200px;
}

tr:nth-child(even) {
  background-color: #f2f2f2;
}

th {
  background-color: rgb(233, 12, 12);
  color: white;
}

</style>
</head>
<body>
  </body>
  </html>