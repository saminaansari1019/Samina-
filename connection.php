<?php
$hostname ='localhost';
$user ='root';
$password ='';
$database = 'folder';

$con = mysqli_connect($hostname,$user,$password,$database);
// if($con){
//     echo 'database connected';
// }else{
//     echo 'database connect failed';
// }
if (!$con) {
    echo 'database not connected';
}





?>