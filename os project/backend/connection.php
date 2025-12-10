<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "simulation";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
 echo "Connected successfully";
}

?>