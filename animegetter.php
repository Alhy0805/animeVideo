<?php
session_start();
require_once "db.php";


$sql = "SELECT * FROM anime_property ORDER BY id ASC";
$result = $conn->query($sql);

$animeList = [];
while ($row = $result->fetch_assoc()) {
    $row['genre'] = json_decode($row['genre'], true);
    $animeList[] = $row;
}

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
echo json_encode($animeList, JSON_UNESCAPED_SLASHES);

