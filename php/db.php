<?php
$host = "127.0.0.1:3307";
$username = "ai-health";
$password = "health___1234";
$dbname = "ai-health_db";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    // echo "Connection successful!";
}
// $host = "127.0.0.1:3307";
// $username = "health_user";
// $password = "health___1234";
// $dbname = "health_db";

// $conn = new mysqli($host, $username, $password, $dbname);

// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// } else {
//     // echo "Connection successful!";
// }
?>
