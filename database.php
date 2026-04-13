<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "db_event_portal";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Error in connection: " . $conn->connect_error);
} else {
    echo "Connection to database established.";
}
?>
