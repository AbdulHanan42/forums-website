<?php
// script to connection to the database
$server = "localhost";
$username = "root";
$password = "";
$database = "idiscuss";

$conn = mysqli_connect($server, $username, $password, $database);
if($conn){
    // echo "Connect Successfully";
}else{
    echo "Error" . mysqli_connect_error($conn);
}
?>