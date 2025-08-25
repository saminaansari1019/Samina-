<?php
session_start();
include 'connection.php';
  if(isset($_POST['Submit'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $age = $_POST['age'];
        $city = $_POST['city'];
        $gender = $_POST['gender'];
        $country = $_POST['Country'];
        

        $sql = "INSERT INTO `form`( `name`, `email`, `age`, `city`, `gender`, `country`)
         VALUES ('$name','$email','$age','$city','$gender','$country')";
         $query = mysqli_query($con, $sql);
  
  if($query){
    // echo 'data inserted successfully';
    $_SESSION['Success Message'] = '  data inserted successfully';
    header('location: table.php');
  }else{
  // echo 'data insertion failed';
  $_SESSION['Error Message'] = 'data insertion failed';
  header('location: table.php');
  }
}



?>