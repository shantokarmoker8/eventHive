<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 1);

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "mobile_service";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed: " . $conn->connect_error]);
    exit;
}
$conn->set_charset("utf8mb4");

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(["success" => false, "message" => "Session expired. Please sign in again."]);
        exit;
    }
}
function requireRole($allowed) {
    $role = $_SESSION['role'] ?? 'admin';
    if (!in_array($role, $allowed)) {
        echo json_encode(["success" => false, "message" => "You do not have permission for this action."]);
        exit;
    }
}
requireLogin();
$currentRole = $_SESSION['role'] ?? 'admin';