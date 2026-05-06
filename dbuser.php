<?php
$conn = new mysqli("localhost", "root", "Alhyohan", "user");
if ($conn->connect_error) {
    die("Database connection failed");
}
?>