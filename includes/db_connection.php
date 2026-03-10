
<?php
$databaseAddress = "localhost";
$databaseName = "projekt";
$databaseUsername = "root"; 
$databasePassword = "";

$conn = new mysqli($databaseAddress, $databaseUsername, $databasePassword, $databaseName);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
 ?>
