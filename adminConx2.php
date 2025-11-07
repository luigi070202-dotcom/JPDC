<?php
$servername = "localhost";
$username = "jpdcadmin";
$password = "jpdcadmin1234";
$dbname = "jpdc";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>