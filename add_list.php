<?php
session_start();
header("Content-Type: application/json");

require_once "dbuser.php";

$data = json_decode(file_get_contents("php://input"), true);
$animeId = intval($data['anime_id']);
$email = $_SESSION['email'];

$stmt = $conn->prepare("SELECT aid FROM user_info WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();


$aidArray = [];

if (!empty($row['aid'])) {
    $aidArray = json_decode($row['aid'], true);
}

if (!in_array($animeId, $aidArray)) {
    $aidArray[] = $animeId;
}


$newAid = json_encode($aidArray);
$_SESSION['aid'] = $newAid;
$update = $conn->prepare("UPDATE user_info SET aid = ? WHERE email = ?");
$update->bind_param("ss", $newAid, $email);
$update->execute();

echo json_encode([
    "message" => "Anime added to your list",
    "aid" => $aidArray
]);
