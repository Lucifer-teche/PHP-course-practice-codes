<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "dbbyphp2";

$sql = "CREATE TABLE `dbbyphp2`.`mytable` (`srNo` INT(3) NOT NULL AUTO_INCREMENT , `fullName` VARCHAR(255) NOT NULL , `phone` INT(11) NOT NULL , `Email` VARCHAR(255) NOT NULL , `dateAndTime` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , PRIMARY KEY (`srNo`)) ENGINE = InnoDB;";

$conn = mysqli_connect($servername, $username, $password);


?>