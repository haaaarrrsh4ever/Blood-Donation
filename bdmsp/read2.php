<!DOCTYPE html>
<html>
<head>
<style>
.container {
  margin: 0 auto;
  max-width: 500px;
}

h1 {
  text-align: center;
  margin-bottom: 30px;
  position: absolute;
  left: 50px;
  right: 50px;
  top: 200px;
  font-size: 60px;
}

label {
  display: block;
  margin-bottom: 0px;
}

select.custom-select {
  margin-bottom: 20px;
  color: rgb(233, 12, 12);
  font-size: 15px;
  border: none;
  cursor: pointer;
  padding: 10px;
  border-radius: 30px;
  background: transparent;
  border: 2px solid rgb(233, 12, 12);
  width: 600px;
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  background-image: url('down-arrow.png');
  background-repeat: no-repeat;
  background-position: right center;
  background-size: 20px;
  padding-right: 30px;
  padding-bottom: 0px;
  text-align: center;
}

input[type="submit"] {
  display: block;
  margin: auto;
  width: 40%;
  padding: 10px;
  background-color: rgb(233, 12, 12);
  color: #fff;
  border: none;
  border-radius: 30px;
  cursor: pointer;
  transition: background-color 0.3s ease;
  position: relative;
}

input[type="submit"]:hover {
  background-color: #3e8e60;
}
</style>
</head>
<body>


<?php
$conn = mysqli_connect('localhost:3307', 'root', '', 'blood');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get distinct blood groups from the database
$bloodGroupQuery = "SELECT DISTINCT blood_group FROM register";
$bloodGroupResult = mysqli_query($conn, $bloodGroupQuery);

// Handle form submission
if (isset($_POST['blood_group'])) {
    $selectedBloodGroup = $_POST['blood_group'];
    if ($selectedBloodGroup === '') {
        $sql = "SELECT * FROM register";
    } else {
        $sql = "SELECT * FROM register WHERE blood_group = '$selectedBloodGroup'";
    }
    $result = mysqli_query($conn, $sql);
} else {
    $selectedBloodGroup = ""; // Default value
    $result = null;
}

echo "<center><br><br>";
echo "<strong><h2>Registered Users</strong></h2><br><br>";

// Display the dropdown list
echo "<form method='POST'>";
echo "<select name='blood_group' id='blood_group' class='custom-select' onchange='this.form.submit()'>";
echo "<option value='' disabled selected>Search Blood Group</option>"; // Placeholder option
echo "<option value=''>All</option>"; // Option for showing all blood groups
while ($row = mysqli_fetch_assoc($bloodGroupResult)) {
    $bloodGroup = $row["blood_group"];
    $selected = ($bloodGroup == $selectedBloodGroup) ? "selected" : "";
    echo "<option value='$bloodGroup' $selected>$bloodGroup</option>";
}
echo "</select>";
echo "</form>";

// Display the table
if ($result && mysqli_num_rows($result) > 0) {
    echo "<table>";
    echo "<tr>";
    echo "<th>Firstname</th>";
    echo "<th>Blood Group</th>";
    echo "<th>Email</th>";
    echo "<th>Gender</th>";
    echo "</tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row["firstname"] . "</td>";
        echo "<td>" . $row["blood_group"] . "</td>";
        echo "<td>" . $row["Email"] . "</td>";
        echo "<td>" . $row["Gender"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No records found.</p>";
}

mysqli_close($conn);
?>

</body>
</html>




<html>
<head>
    <meta charset="UTF-8">
    <title>data read</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body{ font:  @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,200;0,300;0,500;0,700;0,800;1,400;1,600&display=swap'); }
        .wrapper{ width: 360px; padding: 20px; }
         table{ border-collapse : collapse; width:100%; padding:1000px;  } 
         th,td{text-align:center; padding:30px;} 
         tr:nth-child(even){background-color:#f2f2f2;}
         th{background-color:rgb(233, 12, 12); color:white;} 
</style>
</head>
<body>
  </body>
  </html>