<?php
$servername = "localhost";
$username = "root";
$password = "";

$conn = mysqli_connect($servername, $username, $password);

$sql = "CREATE DATABASE dbByPHP2";
$result = mysqli_query ($conn, $sql);



if(!$conn){
    die("Sorry Database creation was failed due to:" . mysqli_connect_error());
}
else{
    echo "DataBase Creation was successful.";
}
if ($result){
    echo "Connection to Database is successful.";
    }
   else {

        echo "Database not created due to: " . mysqli_error($conn);
    }
?>