<?php
$servername = "localhost";
$username = "admin";
$password = "harlyn27salvador";
$dbname = "mobile_price";

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

?>
