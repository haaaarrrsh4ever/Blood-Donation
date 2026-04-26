<?php
   $email= $_POST['email'];
   $password = $_POST['password'];
   
   //databse conncetion
   $con = new mysqli("localhost:3307", "root", "", "blood");
   if($con->connect_error){
    die("failed to connect :".$con->connect_error);
   } else{
        $stmt = $con->prepare("SELECT * FROM admin WHERE  Email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt_result = $stmt->get_result();
        if($stmt_result->num_rows > 0) {
            $data = $stmt_result->fetch_assoc();
            if($data['password'] === $password){
                header("location:../ahome.html");
            } else {
                header("location: ./alogin.html");
            }

        } else {
            header("location: ./alogin.html");
        }
    } 
   

?>




