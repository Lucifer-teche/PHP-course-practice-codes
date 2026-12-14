<?php 
 // include '_dbconnect.php';
 require '_dbconnect.php';
 $database = "dbbyphp2";

echo '<br>';


// Connect to database
                $conn = mysqli_connect($servername, $username, $password);
                if (!$conn){
                    die ("<br>Sorry connection failed due to:" . mysqli_connect_error());
                }
                else{
        // Selecting database
                   mysqli_select_db($conn, $database); // Add this line
                    }
                // Select from tables. 
                $sql ="SELECT * FROM `mytable`";
                $result = mysqli_query($conn, $sql);
                // Show data from table using php mysql
                if($result){
                    $num = mysqli_num_rows($result);
                    echo $num . " records are found.";
                    echo "<br>";
                    while ($row = mysqli_fetch_assoc($result)){
                        echo $row['srNo'] . "Hello " . $row['fullName'] . " Your Phone number is: " . $row['phone'] . " and your email is:" . $row['Email'];
                        echo '<br>';                    
                        }
                }
                else{

                }
 ?>