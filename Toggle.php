<?php
$servername = "Server name";
$username   = "Username";
$password   = "Password";
$dbname     = "Databese name";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_POST['id'];

// Flip 0 -> 1 or 1 -> 0
$conn->query("UPDATE persons SET status = 1 - status WHERE ID = $id");

// Get the new status and send it back
$result = $conn->query("SELECT status FROM persons WHERE ID = $id");
$row = $result->fetch_assoc();

echo $row['status'];

$conn->close();
?>
