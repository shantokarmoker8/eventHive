<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Session expired. Please sign in again."]);
    exit;
}

$module = $_GET['module'] ?? '';
$action = $_GET['action'] ?? '';

$stockTables = [
    'lcd' => 'lcd_stock',
    'backcover' => 'backcover_stock',
    'accessories' => 'accessories_stock'
];

function respond($data) {
    global $conn;
    echo json_encode($data);
    $conn->close();
    exit;
}

/* ---------------- STOCK MODULES (lcd, backcover, accessories) ---------------- */
if (isset($stockTables[$module])) {
    $table = $stockTables[$module];

    if ($action === 'list') {
        $res = $conn->query("SELECT * FROM $table ORDER BY id DESC");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }

    if ($action === 'add') {
        $model = $conn->real_escape_string($_POST['model'] ?? '');
        $qty = (int)($_POST['quantity'] ?? 0);
        $pp = (float)($_POST['purchase_price'] ?? 0);
        $sp = (float)($_POST['sale_price'] ?? 0);
        if ($model === '') respond(["success" => false, "message" => "Name field is required"]);
        $stmt = $conn->prepare("INSERT INTO $table (model, quantity, purchase_price, sale_price) VALUES (?,?,?,?)");
        $stmt->bind_param("sidd", $model, $qty, $pp, $sp);
        $stmt->execute();
        respond(["success" => true, "message" => "Item added successfully", "id" => $stmt->insert_id]);
    }

    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $model = $conn->real_escape_string($_POST['model'] ?? '');
        $qty = (int)($_POST['quantity'] ?? 0);
        $pp = (float)($_POST['purchase_price'] ?? 0);
        $sp = (float)($_POST['sale_price'] ?? 0);
        $stmt = $conn->prepare("UPDATE $table SET model=?, quantity=?, purchase_price=?, sale_price=? WHERE id=?");
        $stmt->bind_param("siddi", $model, $qty, $pp, $sp, $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Item updated successfully"]);
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM $table WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Item deleted successfully"]);
    }
}

/* ---------------- TRANSACTIONS (Purchase / Sale / Expense) ---------------- */
if ($module === 'transaction') {

    if ($action === 'list') {
        $filter = $_GET['type'] ?? 'all';
        $sql = "SELECT * FROM transactions";
        if (in_array($filter, ['purchase','sale','expense'])) {
            $filter_esc = $conn->real_escape_string($filter);
            $sql .= " WHERE type='$filter_esc'";
        }
        $sql .= " ORDER BY txn_date DESC, id DESC";
        $res = $conn->query($sql);
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }

    if ($action === 'add') {
        $type = $conn->real_escape_string($_POST['type'] ?? 'sale');
        $source = $conn->real_escape_string($_POST['item_source'] ?? 'other');
        $name = $conn->real_escape_string($_POST['item_name'] ?? '');
        $qty = (int)($_POST['quantity'] ?? 1);
        $amount = (float)($_POST['amount'] ?? 0);
        $note = $conn->real_escape_string($_POST['note'] ?? '');
        $date = $conn->real_escape_string($_POST['txn_date'] ?? date('Y-m-d'));
        $stmt = $conn->prepare("INSERT INTO transactions (type,item_source,item_name,quantity,amount,note,txn_date) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("sssidss", $type, $source, $name, $qty, $amount, $note, $date);
        $stmt->execute();
        respond(["success" => true, "message" => "Entry recorded successfully"]);
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM transactions WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Entry deleted successfully"]);
    }
}

/* ---------------- DASHBOARD ---------------- */
if ($module === 'dashboard') {

    if ($action === 'summary') {
        $sum = function($type) use ($conn) {
            $r = $conn->query("SELECT COALESCE(SUM(amount),0) t FROM transactions WHERE type='$type'");
            return (float)$r->fetch_assoc()['t'];
        };
        $totalPurchase = $sum('purchase');
        $totalSale = $sum('sale');
        $totalExpense = $sum('expense');
        $profit = $totalSale - $totalPurchase - $totalExpense;

        $count = function($table) use ($conn) {
            $r = $conn->query("SELECT COALESCE(SUM(quantity),0) c FROM $table");
            return (int)$r->fetch_assoc()['c'];
        };

        respond([
            "success" => true,
            "totalPurchase" => $totalPurchase,
            "totalSale" => $totalSale,
            "totalExpense" => $totalExpense,
            "profit" => $profit,
            "lcdCount" => $count('lcd_stock'),
            "backcoverCount" => $count('backcover_stock'),
            "accessoriesCount" => $count('accessories_stock')
        ]);
    }

    if ($action === 'chart') {
        $res = $conn->query("SELECT txn_date, type, SUM(amount) total FROM transactions 
            WHERE txn_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) 
            GROUP BY txn_date, type ORDER BY txn_date ASC");
        $data = [];
        while ($r = $res->fetch_assoc()) $data[] = $r;
        respond(["success" => true, "data" => $data]);
    }
}

respond(["success" => false, "message" => "Invalid request"]);