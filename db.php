<?php
$servername = "localhost";
$username = "root";
$password = "Prime2356#";
$dbname = "assignment1";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO users (id, name, email, phone)
VALUES (1,'John Wafula', 'johnmwani@gmail.com', '1234567890')";

if ($conn->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>