
<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "cyber_incident_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
