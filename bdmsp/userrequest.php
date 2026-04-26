<?php
session_start(); // Start the session

// Check if the user is logged in
if (isset($_SESSION['email'])) {
    $userEmail = $_SESSION['email'];

    $conn = mysqli_connect('localhost:3307', 'root', '', 'blood');
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "SELECT * FROM requestsaction WHERE email='$userEmail'";
    $result = mysqli_query($conn, $sql);

    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,200;0,300;0,500;0,700;0,800;1,400;1,600&display=swap');

:root {
  --navcolor: white;
  --navfont: black;
  --red: rgb(233, 12, 12);
  --box-shadow: 0 .5rem 1rem rgba(0, 0, 0.1);
}

* {
  margin: 0;
  padding: 0;
  list-style: none;
  text-decoration: none;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

body {
  background-color: #fefefe;
}

header {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 80px;
  padding: 30px 100px;
   
  display: flex;
  justify-content: space-between;
  z-index: 99;
  background-image: linear-gradient(rgba(11, 11, 11, 0.2), rgba(0, 0, 0, 0.2));
  backdrop-filter: blur(25px);
  align-items: center;
}

.logo {
  color: #ffffff;
  font-size: 36px;
  font-weight: normal;
}

.logo h2 span {
  color: var(--red);
}

.navigation a {
  position: relative;
  font-size: 1.5em;
  color: #ffffff;
  text-decoration: none;
  font-weight: 500;
  margin-left: 15px;
  transition: color 0.3s ease; /* Smooth color transition */
}

.navigation a::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: -2px;
  width: 0;
  height: 2px;
  background: #ffffff; /* Color of the underline */
  border-radius: 5px; /* Optional: Add rounded corners to the underline */
  transition: width 0.3s ease-out; /* Smooth transition for the underline width */
}

.navigation a:hover {
  color: var(--red);
}

.navigation a:hover::after {
  width: 100%; /* Extend the underline to full width on hover */
}

.navigation .btlogin-popup {
  width: 130px;
  height: 50px;
  background: transparent;
  border: 2px solid #fff;
  outline: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.9em;
  color: #fff;
  font-weight: 500;
  margin-left: 8px;
  transition: .5s;
}

.navigation .btlogin-popup:hover {
  background-color: #fff;
  color: #333;
}

.wrapper {
  width: 100%;
  max-width: 1200px;
  padding: 10px;
  background-color: rgba(255, 255, 255, 0.8);
  border-radius: 20px;
  margin-top: 10px;
}

table {
  width: 127.3%;
  border-collapse: collapse;
}

th, td {
  padding: 10px;
  text-align: center;
}

th {
  background-color: var(--red);
  color: white;
}

.wrapper tr:nth-child(even) {
  background-color: #f3f3f5;
}

.wrapper td, .wrapper th {
  border: 1px solid #dddddd;
}

.wrapper td {
  padding: 8px;
}

.banner {
  width: auto;
  height: auto;
  background: url('../image/yunus-tug-tu6bOG7EM38-unsplash.jpg') no-repeat;
  background-size: cover;
  display: grid;
  place-items: center;
  padding-top: 8rem;
}

.banner h1 {
  font-size: 60px;
  color: #fff;
  position: absolute;
  top: 800px;
}

.banner a {
  display: inline-block;
  font-size: 1em;
  background: #ffffff;
  padding: 2px 3px;
  text-transform: uppercase;
  text-decoration: none;
  font-weight: 500;
  margin-top: 10px;
  color: #fff;
  letter-spacing: 2px;
  transition: 0.2s;
}

.banner a:hover {
  letter-spacing: 6px;
}

.msg {
  height: 300px;
}

.footer {
  background-color: #414141;
  width: 100%;
  text-align: left;
  font-weight: bold;
  font-size: 16px;
  padding: 50px;
  margin-top: 50px;
}

.footer .footer-left,
.footer .footer-center,
.footer .footer-right {
  display: inline-block;
  vertical-align: top;
}

.footer .footer-left {
  width: 33%;
  padding-right: 15px;
}

.footer .about {
  line-height: 20px;
  color: #ffffff;
  font-size: 13px;
  font-weight: normal;
  margin: 0;
}

.footer .about span {
  display: block;
  color: #ffffff;
  font-size: 14px;
  font-weight: bold;
  margin-bottom: 20px;
}

.footer .footer-center {
  width: 30%;
}

.footer .footer-center p {
  display: inline-block;
  color: #ffffff;
  vertical-align: middle;
  margin: 0;
}

.footer .footer-center p span {
  display: block;
  color: #ffffff;
  font-size: 14px;
  font-weight: bold;
  margin-bottom: 20px;
}

.footer .footer-center p a {
  color: rgba(211, 43, 29, 255);
  text-decoration: none;
}

.footer .footer-right {
  width: 35%;
  position: absolute;
  right: 0%;
  top: 2120px;
}

.footer h2 {
  color: #ffffff;
  font-size: 46px;
  font-weight: normal;
  margin: 22px;
}

.footer h2 span {
  color: var(--red);
}

.footer .menu {
  color: #ffffff;
  margin: 20px 0 12px;
  padding: 0;
}

.footer .menu a {
  display: inline-block;
  line-height: 1.8;
  text-decoration: none;
  color: inherit;
}

.footer .menu a:hover {
  color: rgb(255, 255, 255);
}

.deli .para {
  font-size: 30px;
  text-align: center;
}

@media (max-width: 767px) {
  .content {
    padding: 10px;
  }

  .deli .para {
    font-size: 23px;
    text-align: center;
  }

  .deli img {
    width: 100%;
    height: 100%;
  }

  .footer {
    font-size: 14px;
  }

  .footer .footer-left,
  .footer .footer-center,
  .footer .footer-right {
    display: block;
    width: 100%;
    margin-bottom: 60px;
    text-align: center;
  }

  .social {
    padding-left: 60px;
  }
}

.photo {
  padding: 50px;
}

.wrapper {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  grid-gap: 10px;
  align-items: center;
}

.box {
  overflow: hidden;
  border-radius: 20px;
}

.wrapper img {
  width: 100%;
  height: 100%;
  border-radius: 20px;
  transition: 0.5s all ease-in-out;
}

.wrapper img:hover {
  transform: scale(.9);
}

.heading {
  font-size: 28px;
  text-align: center;
  text-decoration: underline 5px;
  text-decoration-color: var(--red);
}

    </style>
    </head>

    <body>
        <header class="navigation">
            <div class="logo">
                 
                <h2> <b>Blood</b><span> <b>Donation </b></span></h2>
                  
            </div>
            <div class="nav1">
                <a href="../bdmsp/home.html">HOME</a>
                <a href="../bdmsp/search1.html">SEARCH BLOOD</a>
                <a href="../bdmsp/about/about.html">ABOUT</a>
                <a href="../bdmsp/userrequest.php">MY REQUEST</a>
            </div>
            <div>
                <a href="../bdmsp/login/login.html"><button class="btlogin-popup">Logout</button></a>
            </div>
        </header>
        <br><br><br><br> 
        <strong>
            <h2>&nbsp; &nbsp; <b>Blood Requests Status :-</b></h2>
        </strong> 
        <div class="wrapper">
            <table>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone No</th>
                    <th>Blood Type</th>
                    <th>Blood Units</th>
                    <th>Hospital Name</th>
                    <th>Message</th>
                    <th>Status</th>
                    <!--<th>Request Valid Till</th>-->
                </tr>
                <?php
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
                        //echo "<td>" . $row["valid_till"] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>No requests found</td></tr>";
                }
                ?>
            </table>
        </div>
    </body>

    </html>
    <?php
    mysqli_close($conn);
} else {
    // User not logged in, redirect to login page
    header("location: ./login.html");
    exit();
}
?>
