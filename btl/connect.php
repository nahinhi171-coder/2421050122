
<?php
//  kết nối php vơi database 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quan_ly_diem_sv";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
?>