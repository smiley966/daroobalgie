<?php
$servername = "localhost";
$username = "u185275597_daroobalgie200"; // replace this with your actual DB username
$password = "20_Daroobalgie";             // replace this with your actual DB password
$dbname = "u185275597_daroobalgie_db";  // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>