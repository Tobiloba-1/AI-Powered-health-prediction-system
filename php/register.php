<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

// Extract data safely
$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';
$age = $data['age'] ?? '';
$gender = $data['gender'] ?? '';
$height = $data['height'] ?? '';
$weight = $data['weight'] ?? '';
$activityLevel = $data['activityLevel'] ?? '';

if (!$name || !$email || !$password || !$age || !$gender || !$height || !$weight || !$activityLevel) {
  echo json_encode(["status" => "error", "message" => "All fields are required"]);
  exit;
}

// Check if email already exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
  echo json_encode(["status" => "error", "message" => "Email already exists"]);
  $check->close();
  exit;
}
$check->close();

// Hash the password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Calculate BMI (weight in kg / (height in meters)^2)
$heightInMeters = $height / 100; // assuming height is in cm
$bmi = round($weight / ($heightInMeters * $heightInMeters), 2);

// Insert user details into the database including BMI
$stmt = $conn->prepare("INSERT INTO users (fullname, email, password, age, gender, height, weight, activity_level, bmi) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssssd", $name, $email, $hashed, $age, $gender, $height, $weight, $activityLevel, $bmi);

if ($stmt->execute()) {
  echo json_encode(["status" => "success", "message" => "Account created successfully"]);
} else {
  echo json_encode(["status" => "error", "message" => "Registration failed. Please try again."]);
}

$stmt->close();
$conn->close();
?>