<?php
header("Content-Type: application/json");
session_start();

$email = $_SESSION['email'];

$conn = new mysqli("localhost", "root", "", "user");

$result = $conn->query(
  "SELECT email, propic FROM user_info WHERE email != '$email'"
);

$users = [];

while ($row = $result->fetch_assoc()) {
  $users[] = [
    "email"  => $row["email"],
    "propic" => $row["propic"]
  ];
}

echo json_encode([
  "success" => true,
  "count"   => count($users),
  "users"   => $users
]);
