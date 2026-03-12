<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  exit(0);
}

include 'db.php';

$result = $conn->query("SELECT id, firstname, lastname, ratings, last_update FROM student_list ORDER BY last_update DESC");

if (!$result) {
  echo json_encode(["status" => "failed", "message" => "Failed to fetch students."]);
  $conn->close();
  exit;
}

$students = [];
while ($row = $result->fetch_assoc()) {
  $row['id']      = (int) $row['id'];
  $row['ratings'] = (int) $row['ratings'];
  $students[] = $row;
}

echo json_encode($students);

$conn->close();
