<?php
require_once 'config.php';

$module = $_GET['module'] ?? '';
$action = $_GET['action'] ?? '';

$stockTables = ['lcd' => 'lcd_stock', 'backcover' => 'backcover_stock', 'accessories' => 'accessories_stock'];

function respond($data) {
    global $conn;
    echo json_encode($data);
    $conn->close();
    exit;
}

/* ---------------- STOCK MODULES ---------------- */
if (isset($stockTables[$module])) {
    $table = $stockTables[$module];

    if ($action === 'list') {
        $res = $conn->query("SELECT * FROM $table ORDER BY id DESC");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }

    if ($action === 'add') {
        requireRole(['admin','cashier']);
        $model = $conn->real_escape_string($_POST['model'] ?? '');
        $qty = (int)($_POST['quantity'] ?? 0);
        $pp = (float)($_POST['purchase_price'] ?? 0);
        $sp = (float)($_POST['sale_price'] ?? 0);
        $rl = (int)($_POST['reorder_level'] ?? 5);
        if ($model === '') respond(["success" => false, "message" => "Name field is required"]);
        $stmt = $conn->prepare("INSERT INTO $table (model, quantity, purchase_price, sale_price, reorder_level) VALUES (?,?,?,?,?)");
        $stmt->bind_param("siddi", $model, $qty, $pp, $sp, $rl);
        $stmt->execute();
        respond(["success" => true, "message" => "Item added successfully", "id" => $stmt->insert_id]);
    }

    if ($action === 'update') {
        requireRole(['admin','cashier']);
        $id = (int)($_POST['id'] ?? 0);
        $model = $conn->real_escape_string($_POST['model'] ?? '');
        $qty = (int)($_POST['quantity'] ?? 0);
        $pp = (float)($_POST['purchase_price'] ?? 0);
        $sp = (float)($_POST['sale_price'] ?? 0);
        $rl = (int)($_POST['reorder_level'] ?? 5);
        $stmt = $conn->prepare("UPDATE $table SET model=?, quantity=?, purchase_price=?, sale_price=?, reorder_level=? WHERE id=?");
        $stmt->bind_param("siddii", $model, $qty, $pp, $sp, $rl, $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Item updated successfully"]);
    }

    if ($action === 'delete') {
        requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM $table WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Item deleted successfully"]);
    }
}

/* ---------------- CUSTOMERS ---------------- */
if ($module === 'customer') {
    if ($action === 'list') {
        $res = $conn->query("SELECT * FROM customers ORDER BY id DESC");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }
    if ($action === 'add') {
        $name = $conn->real_escape_string($_POST['name'] ?? '');
        $phone = $conn->real_escape_string($_POST['phone'] ?? '');
        $email = $conn->real_escape_string($_POST['email'] ?? '');
        $address = $conn->real_escape_string($_POST['address'] ?? '');
        if ($name === '' || $phone === '') respond(["success"=>false,"message"=>"Name and phone are required"]);
        $stmt = $conn->prepare("INSERT INTO customers (name,phone,email,address) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $phone, $email, $address);
        $stmt->execute();
        respond(["success" => true, "message" => "Customer added successfully"]);
    }
    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = $conn->real_escape_string($_POST['name'] ?? '');
        $phone = $conn->real_escape_string($_POST['phone'] ?? '');
        $email = $conn->real_escape_string($_POST['email'] ?? '');
        $address = $conn->real_escape_string($_POST['address'] ?? '');
        $stmt = $conn->prepare("UPDATE customers SET name=?, phone=?, email=?, address=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $phone, $email, $address, $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Customer updated successfully"]);
    }
    if ($action === 'delete') {
        requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM customers WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Customer deleted successfully"]);
    }
}

/* ---------------- SUPPLIERS ---------------- */
if ($module === 'supplier') {
    requireRole(['admin']);
    if ($action === 'list') {
        $res = $conn->query("SELECT * FROM suppliers ORDER BY id DESC");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }
    if ($action === 'add') {
        $name = $conn->real_escape_string($_POST['name'] ?? '');
        $phone = $conn->real_escape_string($_POST['phone'] ?? '');
        $email = $conn->real_escape_string($_POST['email'] ?? '');
        $address = $conn->real_escape_string($_POST['address'] ?? '');
        $due = (float)($_POST['due_amount'] ?? 0);
        if ($name === '') respond(["success"=>false,"message"=>"Supplier name is required"]);
        $stmt = $conn->prepare("INSERT INTO suppliers (name,phone,email,address,due_amount) VALUES (?,?,?,?,?)");
        $stmt->bind_param("ssssd", $name, $phone, $email, $address, $due);
        $stmt->execute();
        respond(["success" => true, "message" => "Supplier added successfully"]);
    }
    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = $conn->real_escape_string($_POST['name'] ?? '');
        $phone = $conn->real_escape_string($_POST['phone'] ?? '');
        $email = $conn->real_escape_string($_POST['email'] ?? '');
        $address = $conn->real_escape_string($_POST['address'] ?? '');
        $due = (float)($_POST['due_amount'] ?? 0);
        $stmt = $conn->prepare("UPDATE suppliers SET name=?, phone=?, email=?, address=?, due_amount=? WHERE id=?");
        $stmt->bind_param("ssssdi", $name, $phone, $email, $address, $due, $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Supplier updated successfully"]);
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM suppliers WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Supplier deleted successfully"]);
    }
}

/* ---------------- REPAIR JOBS ---------------- */
if ($module === 'job') {
    if ($action === 'list') {
        $filter = $_GET['status'] ?? 'all';
        $sql = "SELECT j.*, c.name AS customer_name, c.phone AS customer_phone
                FROM jobs j JOIN customers c ON j.customer_id = c.id";
        if (in_array($filter, ['received','diagnosing','repairing','ready','delivered'])) {
            $filter_esc = $conn->real_escape_string($filter);
            $sql .= " WHERE j.status='$filter_esc'";
        }
        $sql .= " ORDER BY j.id DESC";
        $res = $conn->query($sql);
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }
    if ($action === 'add') {
        $customer_id = (int)($_POST['customer_id'] ?? 0);
        $device = $conn->real_escape_string($_POST['device_model'] ?? '');
        $imei = $conn->real_escape_string($_POST['imei'] ?? '');
        $problem = $conn->real_escape_string($_POST['problem_description'] ?? '');
        $estimate = (float)($_POST['estimated_cost'] ?? 0);
        $technician = $conn->real_escape_string($_POST['technician'] ?? '');
        if ($customer_id === 0 || $device === '') respond(["success"=>false,"message"=>"Customer and device model are required"]);
        $stmt = $conn->prepare("INSERT INTO jobs (customer_id, device_model, imei, problem_description, estimated_cost, technician) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("isssds", $customer_id, $device, $imei, $problem, $estimate, $technician);
        $stmt->execute();
        respond(["success" => true, "message" => "Job created successfully"]);
    }
    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $device = $conn->real_escape_string($_POST['device_model'] ?? '');
        $imei = $conn->real_escape_string($_POST['imei'] ?? '');
        $problem = $conn->real_escape_string($_POST['problem_description'] ?? '');
        $parts = $conn->real_escape_string($_POST['parts_used'] ?? '');
        $status = $conn->real_escape_string($_POST['status'] ?? 'received');
        $estimate = (float)($_POST['estimated_cost'] ?? 0);
        $final = (float)($_POST['final_cost'] ?? 0);
        $warranty = (int)($_POST['warranty_days'] ?? 0);
        $technician = $conn->real_escape_string($_POST['technician'] ?? '');
        $stmt = $conn->prepare("UPDATE jobs SET device_model=?, imei=?, problem_description=?, parts_used=?, status=?, estimated_cost=?, final_cost=?, warranty_days=?, technician=? WHERE id=?");
        $stmt->bind_param("sssssddisi", $device, $imei, $problem, $parts, $status, $estimate, $final, $warranty, $technician, $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Job updated successfully"]);
    }
    if ($action === 'delete') {
        requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM jobs WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Job deleted successfully"]);
    }
}

/* ---------------- TRANSACTIONS ---------------- */
if ($module === 'transaction') {
    if ($action === 'list') {
        $filter = $_GET['type'] ?? 'all';
        $from = $_GET['from'] ?? '';
        $to = $_GET['to'] ?? '';
        $sql = "SELECT * FROM transactions WHERE 1=1";
        if (in_array($filter, ['purchase','sale','expense'])) {
            $filter_esc = $conn->real_escape_string($filter);
            $sql .= " AND type='$filter_esc'";
        }
        if ($from !== '') $sql .= " AND txn_date >= '".$conn->real_escape_string($from)."'";
        if ($to !== '') $sql .= " AND txn_date <= '".$conn->real_escape_string($to)."'";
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
        $customer_id = !empty($_POST['customer_id']) ? (int)$_POST['customer_id'] : null;
        $stmt = $conn->prepare("INSERT INTO transactions (type,item_source,item_name,quantity,amount,note,txn_date,customer_id) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sssidssi", $type, $source, $name, $qty, $amount, $note, $date, $customer_id);
        $stmt->execute();
        respond(["success" => true, "message" => "Entry recorded successfully", "id" => $stmt->insert_id]);
    }
    if ($action === 'delete') {
        requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM transactions WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Entry deleted successfully"]);
    }
    if ($action === 'invoice') {
        $id = (int)($_GET['id'] ?? 0);
        $sql = "SELECT t.*, c.name AS customer_name, c.phone AS customer_phone FROM transactions t
                LEFT JOIN customers c ON t.customer_id = c.id WHERE t.id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        respond(["success" => true, "data" => $r]);
    }
}

/* ---------------- USERS / STAFF (admin only) ---------------- */
if ($module === 'user') {
    requireRole(['admin']);
    if ($action === 'list') {
        $res = $conn->query("SELECT id, username, full_name, role FROM users ORDER BY id DESC");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }
    if ($action === 'add') {
        $username = $conn->real_escape_string($_POST['username'] ?? '');
        $password = $conn->real_escape_string($_POST['password'] ?? '');
        $fullname = $conn->real_escape_string($_POST['full_name'] ?? '');
        $role = $conn->real_escape_string($_POST['role'] ?? 'cashier');
        if ($username === '' || $password === '') respond(["success"=>false,"message"=>"Username and password are required"]);
        $stmt = $conn->prepare("INSERT INTO users (username,password,full_name,role) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $username, $password, $fullname, $role);
        if(!$stmt->execute()) respond(["success"=>false,"message"=>"Username already exists"]);
        respond(["success" => true, "message" => "Staff account created successfully"]);
    }
    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $fullname = $conn->real_escape_string($_POST['full_name'] ?? '');
        $role = $conn->real_escape_string($_POST['role'] ?? 'cashier');
        $stmt = $conn->prepare("UPDATE users SET full_name=?, role=? WHERE id=?");
        $stmt->bind_param("ssi", $fullname, $role, $id);
        $stmt->execute();
        if (!empty($_POST['password'])) {
            $password = $conn->real_escape_string($_POST['password']);
            $stmt2 = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt2->bind_param("si", $password, $id);
            $stmt2->execute();
        }
        respond(["success" => true, "message" => "Staff account updated successfully"]);
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)$_SESSION['user_id']) respond(["success"=>false,"message"=>"You cannot delete your own account"]);
        $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Staff account deleted successfully"]);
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

        $jobStats = $conn->query("SELECT status, COUNT(*) c FROM jobs GROUP BY status");
        $jobs = [];
        while ($r = $jobStats->fetch_assoc()) $jobs[$r['status']] = (int)$r['c'];

        $lowStock = [];
        foreach (['lcd_stock'=>'LCD','backcover_stock'=>'Back Cover','accessories_stock'=>'Accessories'] as $tbl=>$label) {
            $res = $conn->query("SELECT model, quantity, reorder_level FROM $tbl WHERE quantity <= reorder_level");
            while ($r = $res->fetch_assoc()) {
                $r['category'] = $label;
                $lowStock[] = $r;
            }
        }

        respond([
            "success" => true,
            "totalPurchase" => $totalPurchase, "totalSale" => $totalSale,
            "totalExpense" => $totalExpense, "profit" => $profit,
            "lcdCount" => $count('lcd_stock'), "backcoverCount" => $count('backcover_stock'),
            "accessoriesCount" => $count('accessories_stock'),
            "jobStats" => $jobs, "lowStock" => $lowStock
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

/* ---------------- REPORTS ---------------- */
if ($module === 'reports') {
    requireRole(['admin']);
    if ($action === 'topselling') {
        $from = $_GET['from'] ?? date('Y-m-01');
        $to = $_GET['to'] ?? date('Y-m-d');
        $stmt = $conn->prepare("SELECT item_name, SUM(quantity) qty, SUM(amount) total FROM transactions 
            WHERE type='sale' AND txn_date BETWEEN ? AND ? GROUP BY item_name ORDER BY total DESC LIMIT 10");
        $stmt->bind_param("ss", $from, $to);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }
}

respond(["success" => false, "message" => "Invalid request"]);