<?php
session_start(); // ✅ Start session before any output

// ✅ Use a specific origin instead of * (to allow session cookies)
header("Access-Control-Allow-Origin: http://localhost:8080"); // adjust for your React app
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

include "db.php";

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

if (!$email || !$password) {
  echo json_encode(["status" => "error", "message" => "Email and password are required"]);
  exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
  if (password_verify($password, $row['password'])) {
    // ✅ Save session data for logged-in user
    $_SESSION['user_id'] = $row['id'];
    $_SESSION['fullname'] = $row['fullname'];

    echo json_encode([
      "status" => "success",
      "message" => "Login successful",
      "user" => [
        "id" => $row['id'],
        "fullname" => $row['fullname'],
        "email" => $row['email']
      ]
    ]);
  } else {
    echo json_encode(["status" => "error", "message" => "Invalid password"]);
  }
} else {
  echo json_encode(["status" => "error", "message" => "Email not found"]);
}

$stmt->close();
$conn->close();
?>
