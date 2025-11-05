<?php
session_start();

// ✅ Allow only your frontend domain (never use * with credentials)
header("Access-Control-Allow-Origin: http://localhost:8080");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Content-Type: application/json");

// ✅ Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include "db.php";

// ✅ Ensure session contains a logged-in user
if (!isset($_SESSION['user_id'])) {
  echo json_encode(["status" => "error", "message" => "User not logged in"]);
  exit;
}

$userId = $_SESSION['user_id'];

// ✅ Fetch user info from DB INCLUDING the stored BMI
$stmt = $conn->prepare("SELECT fullname, email, age, gender, height, weight, activity_level, bmi FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  $user = $result->fetch_assoc();

  // ✅ Estimate calorie target
  $baseCalories = ($user['gender'] === 'male') ? 2000 : 1800;
  if ($user['activity_level'] === 'high') $baseCalories += 400;
  elseif ($user['activity_level'] === 'moderate') $baseCalories += 200;
  else $baseCalories -= 100;

  // ✅ Add computed calorie field (BMI comes from database)
  $user['calorie_target'] = $baseCalories . " kcal/day";

  echo json_encode(["status" => "success", "user" => $user]);
} else {
  echo json_encode(["status" => "error", "message" => "User not found"]);
}

$stmt->close();
$conn->close();
?>