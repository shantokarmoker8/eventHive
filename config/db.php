<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "mobile_service_pos";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}
function requireRole($allowed) {
    $role = $_SESSION['role'] ?? 'admin';
    if (!in_array($role, $allowed)) {
        http_response_code(403);
        die("Access denied.");
    }
}
function getCurrency($conn) {
    $r = $conn->query("SELECT setting_value FROM settings WHERE setting_key='currency_symbol'");
    $row = $r ? $r->fetch_assoc() : null;
    return $row ? $row['setting_value'] : '৳';
}

/* ---------- PERMISSION SYSTEM ---------- */
function hasPermission($key) {
    $role = $_SESSION['role'] ?? 'admin';
    if ($role === 'admin') return true;
    $perms = json_decode($_SESSION['permissions'] ?? '[]', true);
    if (!is_array($perms)) $perms = [];
    return in_array($key, $perms);
}
function requirePermission($key) {
    if (!hasPermission($key)) {
        http_response_code(403);
        echo json_encode(["success" => false, "message" => "You do not have permission to perform this action."]);
        exit;
    }
}