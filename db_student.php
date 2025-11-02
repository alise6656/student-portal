<?php
$servername = "db";
$username = "root"; // MySQL username
$password = "root_password"; // MySQL password
$database = "lamp_db"; // your database name

$conn = new mysqli($servername, $username, $password, $database);
//if there is an error then prints this error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}