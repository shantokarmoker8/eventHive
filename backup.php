<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') { die('Access denied'); }
$conn = new mysqli("localhost", "root", "", "mobile_service_pos");
if ($conn->connect_error) die('Connection failed');
$conn->set_charset("utf8mb4");

header('Content-Type: application/sql');
header('Content-Disposition: attachment; filename="backup_'.date('Y-m-d_His').'.sql"');

$tables = ['users','customers','suppliers','categories','accessories_stock','parts_stock','mobile_stock','purchase_records','sale_records','jobs','payments','settings'];
$output = "-- Mobile Service POS Backup\n-- Generated: ".date('Y-m-d H:i:s')."\n\n";
foreach ($tables as $table) {
    $res = $conn->query("SELECT * FROM `$table`");
    if (!$res) continue;
    $output .= "\n-- Table: $table\n";
    while ($row = $res->fetch_assoc()) {
        $cols = array_keys($row);
        $vals = array_map(function($v) use ($conn) { return $v === null ? "NULL" : "'".$conn->real_escape_string($v)."'"; }, array_values($row));
        $output .= "INSERT INTO `$table` (`".implode("`,`",$cols)."`) VALUES (".implode(",",$vals).");\n";
    }
}
echo $output;
$conn->close();