<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "schoolai";

$conn = new mysqli($host, $user, $password, $dbname);
$conn->set_charset("utf8");
// چک کردن اتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>