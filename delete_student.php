<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  exit(0);
}

include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$id = isset($data['id']) ? intval($data['id']) : 0;

if ($id <= 0) {
  echo json_encode(["status" => "failed", "message" => "Invalid ID."]);
  exit;
}

$stmt = $conn->prepare("DELETE FROM student_list WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
  echo json_encode(["status" => "ok", "message" => "Student has been deleted."]);
} else {
  echo json_encode(["status" => "failed", "message" => "Student not found or could not be deleted."]);
}
$stmt->close();
$conn->close();
