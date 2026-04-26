<?php

$servername = "localhost:3307";
$username = "root";
$password = "";
$database = "blood";

try {
    // Attempt to connect to the database
    $dbh = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
  
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Search for donors with selected blood group
    if (isset($_POST['blood_group'])) {
        $bloodgroup = $_POST['blood_group'];
        $stmt = $dbh->prepare("SELECT * FROM admin2 WHERE Blood_group=:blood_group AND quantity >= 1");
        $stmt->bindParam(':blood_group', $bloodgroup);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $row_count = count($result);

        echo "<center><br><br>";
        echo "<strong><h2>Hospitals with blood group $bloodgroup:</strong></h2><br><br>";
        echo "<table>";
        echo "<tr>";
        echo "<th>Hospital</th>";
        echo "<th>Blood Group</th>";
        echo "<th>Blood Units</th>";
        echo "<th>Location</th>";
          // Added this line for the new column
        echo "<th>Action</th>";
        echo "</tr>";

        if ($row_count > 0) {
            foreach ($result as $row) {
                echo "<tr>";
                echo "<td>" . $row['hospital_name'] . "</td>";
                echo "<td>" . $row['Blood_group'] . "</td>";
                echo "<td>" . $row['quantity'] . "</td>";
                echo "<td>" . $row['location'] . "</td>";
                 // Added this line for the new column
                echo "<td><a href='request/request.html' class='btn btn-primary'>Request</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No donors found with blood group $bloodgroup or quantity less than 1.</td></tr>";
        }

        echo "</table>";
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

?>


<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<style>
    body { font: 15px times new roman; }
    .wrapper { width: 360px; padding: 20px; }
    table { border-collapse: collapse; width: 180%; padding: 1000px; position:relative; left: -320px; } 
    th, td { text-align: center; padding: 30px; } 
    td { background-color: #fff; }
    th { background-color: rgb(233, 12, 12); color: white; } 
</style>







<!-- navigation bar -->

<header>
     
  <div class="logo"><h2> Blood<span> Donation</span></h2>
  </div>
  
  <nav class="navigation">
      <div class="nav1">
        <a href="../bdmsp/home.html">HOME</a>             
        <a href="../bdmsp/search1.html">SEARCH BLOOD</a>
        <a href="../bdmsp/about/about.html">ABOUT</a>
        <a href="../bdmsp/userrequest.php">MY REQUEST</a>
      </div>
      <div>
          <a href="../bdmsp/login/login.html"><button class="btlogin-popup ">Logout</button></a>
      </div>
  </nav>
</header>

  </body>
  </html>


  <style>
  
  
@import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,200;0,300;0,500;0,700;0,800;1,400;1,600&display=swap');
:root{
  --navcolor:white;
  --navfont:black;
  --red: rgb(233, 12, 12);
  --box-shadow:0 .5rem 1rem rgba(0,0,0.1)
}
*{
  
  margin: 0;
  padding: 0;
  list-style: none;
  text-decoration: none;
  /* font-family:sans-serif; */
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
  text-align: center;

}
body{
  background-color: #fefefe;
}




/* navigation bar  */



body{
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: url(image/joanna-kosinska-1_CMoFsPfso-unsplash.jpg) no-repeat;
    background-size: cover;
    background-position: center;
    backdrop-filter: blur(8px);

}


header{
  position: fixed;
  top:0;
  left: 0;
  width: 100%;
  height: 80px;
  padding: 20px 100px;
  display: flex;
  justify-content: space-between;
  z-index: 99;
  background-image: linear-gradient(rgba(11, 11, 11, 0.2),rgba(0,0,0,0.2));
  backdrop-filter: blur(25px);
  align-items: center;

}

.logo{
  color: #ffffff;
  font-size: 36px;
  font-weight: normal;
  margin: 0;
}

.logo h2 span {
  color:  rgba(233, 12, 12); 
}


.navigation a {
  position: relative;
  font-size: 0.5cm;
  color: #ffffff;
  text-decoration: none;
  font-weight: 500;
  margin-left: 20px;

}

.nav1 a::after{
  content: '';
  position: absolute ;
  left: 0;
  bottom: -2px;
  width: 0;
  height: 2px;
  background: #fff;
  border-radius: 5px;
  transform-origin: right;
  transition: width .3s ease-out; 
}
.navigation a:hover::after {
  transform-origin: left;
  width: 100%;
}

.navigation .btlogin-popup {
  width: 130px;
  height: 50px;
  background: transparent;
  border: 2px solid #fff;
  outline:none;
  border-radius: 6px;
  cursor: pointer;
  font-size: .5cm;
  color: #ffffff;
  font-weight: 500;
  margin-left: 20px;
  transition: .5s;
}

.navigation .btlogin-popup:hover {
  background-color: #fff;
  color: #333;
}

/* code for login botton*/
.navigation {
display: flex;
justify-content: space-between;
align-items: center;
}

.btlogin-popup {
padding: 10px 20px;
background-color: #4CAF50;
color: white;
border: none;
border-radius: 5px;
cursor: pointer;
}
</style>


