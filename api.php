<?php
require_once __DIR__ . '/config/db.php';
requireLogin();
header('Content-Type: application/json; charset=utf-8');

$module = $_GET['module'] ?? '';
$action = $_GET['action'] ?? '';
$userName = $_SESSION['full_name'] ?? $_SESSION['username'] ?? '';

function respond($data) { global $conn; echo json_encode($data); $conn->close(); exit; }

/* Helper: log a transaction row */
function logTxn($conn, $type, $source, $name, $qty, $amount, $note, $custName='', $custPhone='') {
    global $userName;
    $date = date('Y-m-d');
    $stmt = $conn->prepare("INSERT INTO transactions (type,item_source,item_name,quantity,amount,note,txn_date,customer_name,customer_phone,created_by_name) VALUES (?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sssidssss s", $type, $source, $name, $qty, $amount, $note, $date, $custName, $custPhone, $userName);
    // fix bind_param types string (10 params: s s s i d s s s s s)
}

/* ---------------- STOCK MODULES (accessories, parts, mobile) ---------------- */
$stockTables = ['accessories'=>'accessories_stock', 'parts'=>'parts_stock', 'mobile'=>'mobile_stock'];

if (isset($stockTables[$module])) {
    $table = $stockTables[$module];

    if ($action === 'list') {
        $res = $conn->query("SELECT * FROM $table ORDER BY id DESC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success"=>true,"data"=>$rows]);
    }

    if ($action === 'add') {
        requireRole(['admin','cashier']);
        $qty = (int)($_POST['quantity'] ?? 0);
        $pp = (float)($_POST['purchase_price'] ?? 0);
        $sp = (float)($_POST['sale_price'] ?? 0);
        $rl = (int)($_POST['reorder_level'] ?? 5);

        if ($module === 'accessories') {
            $model = $conn->real_escape_string($_POST['model'] ?? '');
            if ($model === '') respond(["success"=>false,"message"=>"Name is required"]);
            $stmt = $conn->prepare("INSERT INTO accessories_stock (model,quantity,purchase_price,sale_price,reorder_level) VALUES (?,?,?,?,?)");
            $stmt->bind_param("siddi", $model, $qty, $pp, $sp, $rl);
            $stmt->execute();
            $itemName = $model;
        } elseif ($module === 'parts') {
            $category = $conn->real_escape_string($_POST['category'] ?? 'other');
            $model = $conn->real_escape_string($_POST['model'] ?? '');
            if ($model === '') respond(["success"=>false,"message"=>"Model is required"]);
            $stmt = $conn->prepare("INSERT INTO parts_stock (category,model,quantity,purchase_price,sale_price,reorder_level) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param("ssiddi", $category, $model, $qty, $pp, $sp, $rl);
            $stmt->execute();
            $itemName = $model;
        } else { // mobile
            $phone_type = $conn->real_escape_string($_POST['phone_type'] ?? 'smartphone');
            $brand = $conn->real_escape_string($_POST['brand'] ?? '');
            $model = $conn->real_escape_string($_POST['model'] ?? '');
            $imei = $conn->real_escape_string($_POST['imei'] ?? '');
            if ($brand === '' || $model === '') respond(["success"=>false,"message"=>"Brand and model are required"]);
            $stmt = $conn->prepare("INSERT INTO mobile_stock (phone_type,brand,model,imei,quantity,purchase_price,sale_price,reorder_level) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->bind_param("ssssiddi", $phone_type, $brand, $model, $imei, $qty, $pp, $sp, $rl);
            $stmt->execute();
            $itemName = "$brand $model";
        }

        // Auto-log as a purchase transaction (feeds dashboard totals, no dedicated tab needed)
        if ($qty > 0 && $pp > 0) {
            $purchaseAmount = $qty * $pp;
            $stmt2 = $conn->prepare("INSERT INTO transactions (type,item_source,item_name,quantity,amount,note,txn_date,created_by_name) VALUES ('purchase',?,?,?,?,?,?,?)");
            $note = 'Stock added';
            $date = date('Y-m-d');
            $stmt2->bind_param("ssidsss", $module, $itemName, $qty, $purchaseAmount, $note, $date, $userName);
            $stmt2->execute();
        }
        respond(["success"=>true,"message"=>"Item added to stock successfully"]);
    }

    if ($action === 'update') {
        requireRole(['admin','cashier']);
        $id = (int)($_POST['id'] ?? 0);
        $qty = (int)($_POST['quantity'] ?? 0);
        $pp = (float)($_POST['purchase_price'] ?? 0);
        $sp = (float)($_POST['sale_price'] ?? 0);
        $rl = (int)($_POST['reorder_level'] ?? 5);

        if ($module === 'accessories') {
            $model = $conn->real_escape_string($_POST['model'] ?? '');
            $stmt = $conn->prepare("UPDATE accessories_stock SET model=?,quantity=?,purchase_price=?,sale_price=?,reorder_level=? WHERE id=?");
            $stmt->bind_param("siddii", $model, $qty, $pp, $sp, $rl, $id);
        } elseif ($module === 'parts') {
            $category = $conn->real_escape_string($_POST['category'] ?? 'other');
            $model = $conn->real_escape_string($_POST['model'] ?? '');
            $stmt = $conn->prepare("UPDATE parts_stock SET category=?,model=?,quantity=?,purchase_price=?,sale_price=?,reorder_level=? WHERE id=?");
            $stmt->bind_param("ssiddii", $category, $model, $qty, $pp, $sp, $rl, $id);
        } else {
            $phone_type = $conn->real_escape_string($_POST['phone_type'] ?? 'smartphone');
            $brand = $conn->real_escape_string($_POST['brand'] ?? '');
            $model = $conn->real_escape_string($_POST['model'] ?? '');
            $imei = $conn->real_escape_string($_POST['imei'] ?? '');
            $stmt = $conn->prepare("UPDATE mobile_stock SET phone_type=?,brand=?,model=?,imei=?,quantity=?,purchase_price=?,sale_price=?,reorder_level=? WHERE id=?");
            $stmt->bind_param("ssssiddii", $phone_type, $brand, $model, $imei, $qty, $pp, $sp, $rl, $id);
        }
        $stmt->execute();
        respond(["success"=>true,"message"=>"Item updated successfully"]);
    }

    if ($action === 'delete') {
        requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM $table WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success"=>true,"message"=>"Item deleted successfully"]);
    }

    if ($action === 'sell') {
        $id = (int)($_POST['id'] ?? 0);
        $sellQty = (int)($_POST['sell_qty'] ?? 0);
        $custName = $conn->real_escape_string($_POST['customer_name'] ?? '');
        $custPhone = $conn->real_escape_string($_POST['customer_phone'] ?? '');

        $res = $conn->query("SELECT * FROM $table WHERE id=$id");
        $item = $res->fetch_assoc();
        if (!$item) respond(["success"=>false,"message"=>"Item not found"]);
        if ($sellQty <= 0 || $sellQty > $item['quantity']) respond(["success"=>false,"message"=>"Invalid quantity. Available: ".$item['quantity']]);

        $itemName = $module === 'mobile' ? $item['brand'].' '.$item['model'] : $item['model'];
        $saleAmount = $sellQty * $item['sale_price'];

        $newQty = $item['quantity'] - $sellQty;
        $conn->query("UPDATE $table SET quantity=$newQty WHERE id=$id");

        $stmt = $conn->prepare("INSERT INTO transactions (type,item_source,item_name,quantity,amount,note,txn_date,customer_name,customer_phone,created_by_name) VALUES ('sale',?,?,?,?,?,?,?,?,?)");
        $note = 'Sold from stock';
        $date = date('Y-m-d');
        $stmt->bind_param("ssidsssss", $module, $itemName, $sellQty, $saleAmount, $note, $date, $custName, $custPhone, $userName);
        $stmt->execute();
        respond(["success"=>true,"message"=>"Sale recorded successfully","txn_id"=>$stmt->insert_id]);
    }
}

/* ---------------- CUSTOMERS ---------------- */
if ($module === 'customer') {
    if ($action === 'list') {
        $res = $conn->query("SELECT * FROM customers ORDER BY id DESC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success"=>true,"data"=>$rows]);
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
        respond(["success"=>true,"message"=>"Customer added successfully"]);
    }
    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = $conn->real_escape_string($_POST['name'] ?? '');
        $phone = $conn->real_escape_string($_POST['phone'] ?? '');
        $email = $conn->real_escape_string($_POST['email'] ?? '');
        $address = $conn->real_escape_string($_POST['address'] ?? '');
        $stmt = $conn->prepare("UPDATE customers SET name=?,phone=?,email=?,address=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $phone, $email, $address, $id);
        $stmt->execute();
        respond(["success"=>true,"message"=>"Customer updated successfully"]);
    }
    if ($action === 'delete') {
        requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM customers WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success"=>true,"message"=>"Customer deleted successfully"]);
    }
}

/* ---------------- SUPPLIERS ---------------- */
if ($module === 'supplier') {
    requireRole(['admin']);
    if ($action === 'list') {
        $res = $conn->query("SELECT * FROM suppliers ORDER BY id DESC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success"=>true,"data"=>$rows]);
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
        respond(["success"=>true,"message"=>"Supplier added successfully"]);
    }
    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = $conn->real_escape_string($_POST['name'] ?? '');
        $phone = $conn->real_escape_string($_POST['phone'] ?? '');
        $email = $conn->real_escape_string($_POST['email'] ?? '');
        $address = $conn->real_escape_string($_POST['address'] ?? '');
        $due = (float)($_POST['due_amount'] ?? 0);
        $stmt = $conn->prepare("UPDATE suppliers SET name=?,phone=?,email=?,address=?,due_amount=? WHERE id=?");
        $stmt->bind_param("ssssdi", $name, $phone, $email, $address, $due, $id);
        $stmt->execute();
        respond(["success"=>true,"message"=>"Supplier updated successfully"]);
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM suppliers WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success"=>true,"message"=>"Supplier deleted successfully"]);
    }
}

/* ---------------- JOBS ---------------- */
if ($module === 'job') {
    if ($action === 'list') {
        $filter = $_GET['status'] ?? 'all';
        $sql = "SELECT j.*, c.name AS customer_name, c.phone AS customer_phone FROM jobs j JOIN customers c ON j.customer_id=c.id";
        if (in_array($filter, ['received','diagnosing','repairing','ready','delivered'])) {
            $sql .= " WHERE j.status='".$conn->real_escape_string($filter)."'";
        }
        $sql .= " ORDER BY j.id DESC";
        $res = $conn->query($sql);
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success"=>true,"data"=>$rows]);
    }
    if ($action === 'add') {
        $customer_id = (int)($_POST['customer_id'] ?? 0);
        $device = $conn->real_escape_string($_POST['device_model'] ?? '');
        $imei = $conn->real_escape_string($_POST['imei'] ?? '');
        $problem = $conn->real_escape_string($_POST['problem_description'] ?? '');
        $estimate = (float)($_POST['estimated_cost'] ?? 0);
        $technician = $conn->real_escape_string($_POST['technician'] ?? '');
        if ($customer_id === 0 || $device === '') respond(["success"=>false,"message"=>"Customer and device are required"]);
        $stmt = $conn->prepare("INSERT INTO jobs (customer_id,device_model,imei,problem_description,estimated_cost,technician) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("isssds", $customer_id, $device, $imei, $problem, $estimate, $technician);
        $stmt->execute();
        respond(["success"=>true,"message"=>"Job created successfully"]);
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

        $prevRes = $conn->query("SELECT status, final_cost FROM jobs WHERE id=$id");
        $prev = $prevRes->fetch_assoc();

        $stmt = $conn->prepare("UPDATE jobs SET device_model=?,imei=?,problem_description=?,parts_used=?,status=?,estimated_cost=?,final_cost=?,warranty_days=?,technician=? WHERE id=?");
        $stmt->bind_param("sssssddisi", $device, $imei, $problem, $parts, $status, $estimate, $final, $warranty, $technician, $id);
        $stmt->execute();

        // If job just became delivered with a final cost, log it as a sale
        if ($status === 'delivered' && $prev && $prev['status'] !== 'delivered' && $final > 0) {
            $cres = $conn->query("SELECT c.name, c.phone FROM jobs j JOIN customers c ON j.customer_id=c.id WHERE j.id=$id");
            $c = $cres->fetch_assoc();
            $stmt2 = $conn->prepare("INSERT INTO transactions (type,item_source,item_name,quantity,amount,note,txn_date,customer_name,customer_phone,created_by_name) VALUES ('sale','service',?,1,?,?,?,?,?,?)");
            $note = 'Service job payment';
            $date = date('Y-m-d');
            $itemName = 'Repair: '.$device;
            $stmt2->bind_param("sdssss s", $itemName, $final, $note, $date, $c['name'], $c['phone'], $userName);
        }
        respond(["success"=>true,"message"=>"Job updated successfully"]);
    }
    if ($action === 'delete') {
        requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM jobs WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success"=>true,"message"=>"Job deleted successfully"]);
    }
}

/* ---------------- SALES (view/delete only — created via stock sell or job delivery) ---------------- */
if ($module === 'sale') {
    if ($action === 'list') {
        $res = $conn->query("SELECT * FROM transactions WHERE type='sale' ORDER BY txn_date DESC, id DESC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success"=>true,"data"=>$rows]);
    }
    if ($action === 'invoice') {
        $id = (int)($_GET['id'] ?? 0);
        $res = $conn->query("SELECT * FROM transactions WHERE id=$id");
        $txn = $res->fetch_assoc();
        if (!$txn) respond(["success"=>false,"message"=>"Not found"]);
        $sres = $conn->query("SELECT setting_key, setting_value FROM settings");
        $settings = []; while ($s = $sres->fetch_assoc()) $settings[$s['setting_key']] = $s['setting_value'];
        respond(["success"=>true,"data"=>$txn,"settings"=>$settings]);
    }
    if ($action === 'delete') {
        requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM transactions WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success"=>true,"message"=>"Sale record deleted"]);
    }
}

/* ---------------- EXPENSES ---------------- */
if ($module === 'expense') {
    if ($action === 'list') {
        $res = $conn->query("SELECT * FROM transactions WHERE type='expense' ORDER BY txn_date DESC, id DESC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success"=>true,"data"=>$rows]);
    }
    if ($action === 'add') {
        $name = $conn->real_escape_string($_POST['item_name'] ?? '');
        $amount = (float)($_POST['amount'] ?? 0);
        $note = $conn->real_escape_string($_POST['note'] ?? '');
        $date = $conn->real_escape_string($_POST['txn_date'] ?? date('Y-m-d'));
        if ($name === '' || $amount <= 0) respond(["success"=>false,"message"=>"Description and amount are required"]);
        $stmt = $conn->prepare("INSERT INTO transactions (type,item_source,item_name,quantity,amount,note,txn_date,created_by_name) VALUES ('expense','other',?,1,?,?,?,?)");
        $stmt->bind_param("sdsss", $name, $amount, $note, $date, $userName);
        $stmt->execute();
        respond(["success"=>true,"message"=>"Expense recorded successfully"]);
    }
    if ($action === 'delete') {
        requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM transactions WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success"=>true,"message"=>"Expense deleted successfully"]);
    }
}

/* ---------------- SETTINGS ---------------- */
if ($module === 'settings') {
    if ($action === 'get') {
        $res = $conn->query("SELECT setting_key, setting_value FROM settings");
        $settings = []; while ($r = $res->fetch_assoc()) $settings[$r['setting_key']] = $r['setting_value'];
        respond(["success"=>true,"data"=>$settings]);
    }
    if ($action === 'update') {
        requireRole(['admin']);
        foreach (['shop_name','shop_address','shop_phone','currency_symbol','print_type'] as $key) {
            if (isset($_POST[$key])) {
                $val = $conn->real_escape_string($_POST[$key]);
                $stmt = $conn->prepare("INSERT INTO settings (setting_key,setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=?");
                $stmt->bind_param("sss", $key, $val, $val);
                $stmt->execute();
            }
        }
        respond(["success"=>true,"message"=>"Settings updated successfully"]);
    }
}

/* ---------------- STAFF ---------------- */
if ($module === 'user') {
    requireRole(['admin']);
    if ($action === 'list') {
        $res = $conn->query("SELECT id, username, full_name, role FROM users ORDER BY id DESC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success"=>true,"data"=>$rows]);
    }
    if ($action === 'add') {
        $username = $conn->real_escape_string($_POST['username'] ?? '');
        $password = $conn->real_escape_string($_POST['password'] ?? '');
        $fullname = $conn->real_escape_string($_POST['full_name'] ?? '');
        $role = $conn->real_escape_string($_POST['role'] ?? 'cashier');
        if ($username === '' || $password === '') respond(["success"=>false,"message"=>"Username and password are required"]);
        $stmt = $conn->prepare("INSERT INTO users (username,password,full_name,role) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $username, $password, $fullname, $role);
        if (!$stmt->execute()) respond(["success"=>false,"message"=>"Username already exists"]);
        respond(["success"=>true,"message"=>"Staff account created"]);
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
        respond(["success"=>true,"message"=>"Staff account updated"]);
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)$_SESSION['user_id']) respond(["success"=>false,"message"=>"You cannot delete your own account"]);
        $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success"=>true,"message"=>"Staff account deleted"]);
    }
}


/* ---------------- DASHBOARD ---------------- */
if ($module === 'dashboard') {
    if ($action === 'summary') {
        $sum = function($type) use ($conn) {
            $r = $conn->query("SELECT COALESCE(SUM(amount),0) t FROM transactions WHERE type='$type'");
            return (float)$r->fetch_assoc()['t'];
        };
        $totalPurchase = $sum('purchase'); $totalSale = $sum('sale'); $totalExpense = $sum('expense');
        $profit = $totalSale - $totalPurchase - $totalExpense;

        $jobStats = $conn->query("SELECT status, COUNT(*) c FROM jobs GROUP BY status");
        $jobs = []; while ($r = $jobStats->fetch_assoc()) $jobs[$r['status']] = (int)$r['c'];

        respond(["success"=>true,"totalPurchase"=>$totalPurchase,"totalSale"=>$totalSale,"totalExpense"=>$totalExpense,"profit"=>$profit,"jobStats"=>$jobs]);
    }

    if ($action === 'lowstock') {
        $lowStock = [];
        foreach (['accessories_stock'=>'Accessories','parts_stock'=>'Mobile Parts','mobile_stock'=>'Mobile'] as $tbl=>$label) {
            $res = $conn->query("SELECT model, quantity, reorder_level FROM $tbl WHERE quantity <= reorder_level");
            while ($r = $res->fetch_assoc()) { $r['category'] = $label; $lowStock[] = $r; }
        }
        respond(["success"=>true,"data"=>$lowStock]);
    }

    if ($action === 'chart') {
        $period = $_GET['period'] ?? 'week';
        $labels = []; $sale = []; $purchase = []; $expense = [];

        if ($period === 'today') {
            $labels = ['Today'];
            foreach (['sale','purchase','expense'] as $t) {
                $r = $conn->query("SELECT COALESCE(SUM(amount),0) t FROM transactions WHERE type='$t' AND txn_date=CURDATE()");
                $val = (float)$r->fetch_assoc()['t'];
                if($t=='sale') $sale[]=$val; if($t=='purchase') $purchase[]=$val; if($t=='expense') $expense[]=$val;
            }
        } elseif ($period === 'month') {
            for ($w = 4; $w >= 0; $w--) {
                $startOffset = $w*7+6; $endOffset = $w*7;
                $labels[] = "Week " . (5-$w);
                foreach (['sale','purchase','expense'] as $t) {
                    $r = $conn->query("SELECT COALESCE(SUM(amount),0) t FROM transactions WHERE type='$t' AND txn_date BETWEEN DATE_SUB(CURDATE(), INTERVAL $startOffset DAY) AND DATE_SUB(CURDATE(), INTERVAL $endOffset DAY)");
                    $val = (float)$r->fetch_assoc()['t'];
                    if($t=='sale') $sale[]=$val; if($t=='purchase') $purchase[]=$val; if($t=='expense') $expense[]=$val;
                }
            }
        } else {
            for ($i = 6; $i >= 0; $i--) {
                $date = date('Y-m-d', strtotime("-$i day"));
                $labels[] = date('M d', strtotime($date));
                foreach (['sale','purchase','expense'] as $t) {
                    $r = $conn->query("SELECT COALESCE(SUM(amount),0) t FROM transactions WHERE type='$t' AND txn_date='$date'");
                    $val = (float)$r->fetch_assoc()['t'];
                    if($t=='sale') $sale[]=$val; if($t=='purchase') $purchase[]=$val; if($t=='expense') $expense[]=$val;
                }
            }
        }
        respond(["success"=>true,"labels"=>$labels,"sale"=>$sale,"purchase"=>$purchase,"expense"=>$expense]);
    }

    if ($action === 'salesbyuser') {
        $res = $conn->query("SELECT created_by_name, SUM(amount) total FROM transactions WHERE type='sale' AND created_by_name != '' GROUP BY created_by_name ORDER BY total DESC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success"=>true,"data"=>$rows]);
    }

    if ($action === 'productprofit') {
        $res = $conn->query("SELECT item_source, item_name, quantity, amount FROM transactions WHERE type='sale'");
        $agg = [];
        while ($r = $res->fetch_assoc()) {
            $name = $r['item_name']; $source = $r['item_source'];
            $qty = (int)$r['quantity']; $amount = (float)$r['amount'];
            $unitCost = 0;

            if ($source === 'accessories') {
                $cr = $conn->query("SELECT purchase_price FROM accessories_stock WHERE model='".$conn->real_escape_string($name)."' LIMIT 1");
                if ($crow = $cr->fetch_assoc()) $unitCost = (float)$crow['purchase_price'];
            } elseif ($source === 'parts') {
                $cr = $conn->query("SELECT purchase_price FROM parts_stock WHERE model='".$conn->real_escape_string($name)."' LIMIT 1");
                if ($crow = $cr->fetch_assoc()) $unitCost = (float)$crow['purchase_price'];
            } elseif ($source === 'mobile') {
                $cr = $conn->query("SELECT purchase_price FROM mobile_stock WHERE CONCAT(brand,' ',model)='".$conn->real_escape_string($name)."' LIMIT 1");
                if ($crow = $cr->fetch_assoc()) $unitCost = (float)$crow['purchase_price'];
            }

            $cost = $unitCost * $qty;
            $profit = $amount - $cost;

            if (!isset($agg[$name])) $agg[$name] = ['qty'=>0,'revenue'=>0,'profit'=>0];
            $agg[$name]['qty'] += $qty;
            $agg[$name]['revenue'] += $amount;
            $agg[$name]['profit'] += $profit;
        }
        $rows = [];
        foreach ($agg as $name => $v) $rows[] = ['item_name'=>$name,'qty'=>$v['qty'],'revenue'=>$v['revenue'],'profit'=>$v['profit']];
        usort($rows, function($a,$b){ return $b['profit'] <=> $a['profit']; });
        $rows = array_slice($rows, 0, 8);
        respond(["success"=>true,"data"=>$rows]);
    }
}

/* ---------------- REPORTS ---------------- */
if ($module === 'reports') {
    requireRole(['admin']);
    if ($action === 'topselling') {
        $from = $_GET['from'] ?? date('Y-m-01');
        $to = $_GET['to'] ?? date('Y-m-d');
        $stmt = $conn->prepare("SELECT item_name, SUM(quantity) qty, SUM(amount) total FROM transactions WHERE type='sale' AND txn_date BETWEEN ? AND ? GROUP BY item_name ORDER BY total DESC LIMIT 10");
        $stmt->bind_param("ss", $from, $to);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success"=>true,"data"=>$rows]);
    }
}

respond(["success"=>false,"message"=>"Invalid request"]);