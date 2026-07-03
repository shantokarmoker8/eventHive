<?php
// Expects $pageTitle, $pageSub set by the calling page before include
require_once __DIR__ . '/../config/db.php';
requireLogin();
$fullName = htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']);
$role = $_SESSION['role'] ?? 'admin';
$currency = getCurrency($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title><?php echo htmlspecialchars($pageTitle ?? 'Mobile Service POS'); ?></title>
<link rel="icon" type="image/png" href="assets/fevicon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div id="pageLoader"><img src="assets/loading.gif" alt="Loading"><span>Loading, please wait...</span></div>
<div class="app">