<?php
header("Access-Control-Allow-Origin: http://localhost:8080");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

echo json_encode(["status" => "success", "message" => "CORS is working!"]);
?>