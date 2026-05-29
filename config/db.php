<?php

$conn = new mysqli("localhost", "root", "rohit", "test01");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>