<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

header("Access-Control-Allow-Origin: http://localhost:8080");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

// ✅ Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include "db.php";

// ✅ Must be logged in
if (!isset($_SESSION['user_id'])) {
  echo json_encode(["status" => "error", "message" => "User not logged in"]);
  exit;
}

$userId = $_SESSION['user_id'];

// ✅ Retrieve JSON request data
$data = json_decode(file_get_contents("php://input"), true);

$age = $data['age'] ?? '';
$weight = $data['weight'] ?? '';
$height = $data['height'] ?? '';

// ✅ Validation
if ($age === '' || $weight === '' || $height === '') {
  echo json_encode(["status" => "error", "message" => "All fields are required"]);
  exit;
}

// ✅ Fetch previous BMI if available
$prevStmt = $conn->prepare("SELECT bmi FROM users WHERE id = ?");
$prevStmt->bind_param("i", $userId);
$prevStmt->execute();
$prevResult = $prevStmt->get_result();
$prevData = $prevResult->fetch_assoc();
$previousBmi = $prevData ? $prevData['bmi'] : null;

// ✅ Recalculate BMI (matching register & frontend: 2 decimals)
$heightInMeters = $height / 100;
$newBmi = round($weight / ($heightInMeters * $heightInMeters), 2);

// ✅ Calculate % difference
$percentageChange = null;
if ($previousBmi !== null && $previousBmi > 0) {
  $percentageChange = round((($newBmi - $previousBmi) / $previousBmi) * 100, 1);
}

// ✅ Update users table
$updateStmt = $conn->prepare("UPDATE users SET age=?, weight=?, height=?, bmi=? WHERE id=?");
$updateStmt->bind_param("idddi", $age, $weight, $height, $newBmi, $userId);
$updateStmt->execute();

// ✅ Insert into BMI history
$historyStmt = $conn->prepare("INSERT INTO bmi_history (user_id, bmi, weight) VALUES (?, ?, ?)");
$historyStmt->bind_param("idd", $userId, $newBmi, $weight);
$historyStmt->execute();

echo json_encode([
  "status" => "success",
  "message" => "Health details updated successfully",
  "new_bmi" => $newBmi,
  "previous_bmi" => $previousBmi,
  "percentage_change" => $percentageChange
]);

$prevStmt->close();
$updateStmt->close();
$historyStmt->close();
$conn->close();
?>