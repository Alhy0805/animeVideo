<?php
$conn = new mysqli("localhost", "root", "Alhyohan", "anime");

if ($conn->connect_error) {
    die("Database connection failed");
}
?>
