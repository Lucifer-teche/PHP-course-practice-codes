<?php
// echo 'This is createConnectionToDataBase.php.<br>';
// Crating Connection to database
$servername = "localhost";
$username = "root";
$password = "";
$database = "mysignuppage";
//$database = mydatabase_name;

$conn = mysqli_connect($servername, $username, $password, $database);
 // Die if connection wan not successful

 if (!$conn){
    die ("<br>Sorry connection failed due to:" . mysqli_connect_error());
 }
 else{
 }

?>