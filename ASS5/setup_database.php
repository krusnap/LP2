<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registration";

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS investhub_db";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
}

$conn->select_db($dbname);

$sql = "CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mobile VARCHAR(10) NOT NULL,
    event VARCHAR(200) NOT NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "Table created successfully<br>";
}

$conn->close();

echo "<br>Setup completed!<br>";
echo "<a href='registration.php'>Go to Registration Form</a>";
?>
