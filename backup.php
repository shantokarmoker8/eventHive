<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    die('Access denied');
}
$DB_HOST = "localhost"; $DB_USER = "root"; $DB_PASS = ""; $DB_NAME = "mobile_service";
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) die('Connection failed');
$conn->set_charset("utf8mb4");

header('Content-Type: application/sql');
header('Content-Disposition: attachment; filename="backup_'.date('Y-m-d_His').'.sql"');

$tables = ['users','accessories_stock','parts_stock','mobile_stock','customers','suppliers','jobs','transactions','settings'];
$output = "-- Mobile Service POS Backup\n-- Generated: ".date('Y-m-d H:i:s')."\n\n";

foreach ($tables as $table) {
    $res = $conn->query("SELECT * FROM `$table`");
    if (!$res) continue;
    $output .= "\n-- Table: $table\n";
    while ($row = $res->fetch_assoc()) {
        $cols = array_keys($row);
        $vals = array_map(function($v) use ($conn) {
            return $v === null ? "NULL" : "'".$conn->real_escape_string($v)."'";
        }, array_values($row));
        $output .= "INSERT INTO `$table` (`".implode("`,`",$cols)."`) VALUES (".implode(",",$vals).");\n";
    }
}
echo $output;
$conn->close();