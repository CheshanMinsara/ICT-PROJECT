<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hungry_fork_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    header('Content-Type: application/json');
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Ensure correct character encoding for passwords and usernames
$conn->set_charset("utf8mb4");
