<?php
header('Content-Type: application/json; charset=utf-8');
error_reporting(0);

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "mobile_service";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "DB সংযোগ ব্যর্থ: " . $conn->connect_error]);
    exit;
}
$conn->set_charset("utf8mb4");