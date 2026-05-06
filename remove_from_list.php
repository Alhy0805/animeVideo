<?php
session_start();
header("Content-Type: application/json");

require_once "dbuser.php";
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['anime_id']) || !is_numeric($data['anime_id'])) {
    echo json_encode(["success" => false, "error" => "Invalid anime ID"]);
    exit;
}

$animeId = (int)$data['anime_id'];
$email = $_SESSION['email'] ?? null;

if (!$email) {
    echo json_encode(["success" => false, "error" => "Not logged in"]);
    exit;
}

$stmt = $conn->prepare("SELECT aid FROM user_info WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$aidArray = [];
if (!empty($row['aid'])) {
    $decoded = json_decode($row['aid'], true);
    if (is_array($decoded)) {
        $aidArray = array_map('intval', $decoded);
    }
}

$aidArray = array_values(
    array_filter($aidArray, fn($id) => $id !== $animeId && $id > 0)
);

$newAid = json_encode($aidArray);
$_SESSION['aid'] = $newAid;

$update = $conn->prepare("UPDATE user_info SET aid = ? WHERE email = ?");
$update->bind_param("ss", $newAid, $email);
$update->execute();

echo json_encode([
    "success" => true,
    "aid" => $aidArray
]);
