<?php
$servername = "localhost"; // Change if necessary
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "booking"; // Your database name

// Create connection
$con = new mysqli("localhost", "root", "", "booking");
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
$connection = new mysqli("localhost", "root", "", "booking");

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

?>
