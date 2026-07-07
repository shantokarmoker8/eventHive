<?php
require_once __DIR__ . '/config/db.php';
requireLogin();
header('Content-Type: application/json; charset=utf-8');

$module = $_GET['module'] ?? '';
$action = $_GET['action'] ?? '';
$userName = $_SESSION['full_name'] ?? $_SESSION['username'] ?? '';
$stockTables = ['accessories' => 'accessories_stock', 'parts' => 'parts_stock', 'mobile' => 'mobile_stock'];

function respond($data) {
    global $conn;
    echo json_encode($data);
    $conn->close();
    exit;
}

function addPayment($conn, $type, $amount, $party, $note, $refType, $refId, $date, $createdBy) {
    if ($amount <= 0) return;
    $stmt = $conn->prepare("INSERT INTO payments (type, amount, party_name, note, ref_type, ref_id, payment_date, created_by) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sdsssiss", $type, $amount, $party, $note, $refType, $refId, $date, $createdBy);
    $stmt->execute();
}
function removePayments($conn, $refType, $refId) {
    $stmt = $conn->prepare("DELETE FROM payments WHERE ref_type=? AND ref_id=?");
    $stmt->bind_param("si", $refType, $refId);
    $stmt->execute();
}

/* =========================================================
   CATEGORIES
   ========================================================= */
if ($module === 'category') {
    if ($action === 'list') {
        $type = $conn->real_escape_string($_GET['type'] ?? '');
        $res = $conn->query("SELECT * FROM categories WHERE type='$type' ORDER BY name ASC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }
    if ($action === 'add') {
        $type = $conn->real_escape_string($_POST['type'] ?? '');
        $name = $conn->real_escape_string($_POST['name'] ?? '');
        if ($name === '' || !in_array($type, ['accessories','parts'])) respond(["success"=>false,"message"=>"Category name is required"]);
        $stmt = $conn->prepare("INSERT INTO categories (type, name) VALUES (?,?)");
        $stmt->bind_param("ss", $type, $name);
        $stmt->execute();
        respond(["success"=>true,"message"=>"Category added successfully","id"=>$stmt->insert_id]);
    }
    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = $conn->real_escape_string($_POST['name'] ?? '');
        if ($name === '') respond(["success"=>false,"message"=>"Category name is required"]);
        $stmt = $conn->prepare("UPDATE categories SET name=? WHERE id=?");
        $stmt->bind_param("si", $name, $id);
        $stmt->execute();
        respond(["success"=>true,"message"=>"Category updated successfully"]);
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success"=>true,"message"=>"Category deleted successfully"]);
    }
}

/* =========================================================
   STOCK MODULES: accessories, parts, mobile
   Supplier is REQUIRED on add. No payment input — full amount goes to supplier due.
   ========================================================= */
if (isset($stockTables[$module])) {
    $table = $stockTables[$module];
    $permPrefix = $module; // accessories_edit, parts_edit, mobile_edit ...

    if ($action === 'list') {
        $extraCol = $module === 'mobile' ? '' : ', c.name AS category_name';
        $extraJoin = $module === 'mobile' ? '' : 'LEFT JOIN categories c ON t.category_id = c.id';
        $res = $conn->query("SELECT t.*, s.name AS supplier_name $extraCol FROM $table t
                              LEFT JOIN suppliers s ON t.supplier_id = s.id
                              $extraJoin
                              ORDER BY t.id DESC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }

    if ($action === 'add') {
        requirePermission($permPrefix . '_edit');
        $qty = (int)($_POST['quantity'] ?? 0);
        $pp = (float)($_POST['purchase_price'] ?? 0);
        $sp = (float)($_POST['sale_price'] ?? 0);
        $rl = (int)($_POST['reorder_level'] ?? 5);
        $supplier_id = (int)($_POST['supplier_id'] ?? 0);
        $category_id = (int)($_POST['category_id'] ?? 0);
        $itemName = '';
        $newId = 0;

        if ($supplier_id <= 0) respond(["success" => false, "message" => "Supplier is required to add stock"]);

        if ($module === 'accessories') {
            $model = $conn->real_escape_string($_POST['model'] ?? '');
            if ($model === '') respond(["success" => false, "message" => "Name is required"]);
            $stmt = $conn->prepare("INSERT INTO accessories_stock (category_id,model,quantity,purchase_price,sale_price,reorder_level,supplier_id) VALUES (?,?,?,?,?,?,?)");
            $stmt->bind_param("isiddii", $category_id, $model, $qty, $pp, $sp, $rl, $supplier_id);
            $stmt->execute();
            $itemName = $model;
            $newId = $stmt->insert_id;
        } elseif ($module === 'parts') {
            $model = $conn->real_escape_string($_POST['model'] ?? '');
            if ($model === '') respond(["success" => false, "message" => "Model is required"]);
            $stmt = $conn->prepare("INSERT INTO parts_stock (category_id,model,quantity,purchase_price,sale_price,reorder_level,supplier_id) VALUES (?,?,?,?,?,?,?)");
            $stmt->bind_param("isiddii", $category_id, $model, $qty, $pp, $sp, $rl, $supplier_id);
            $stmt->execute();
            $itemName = $model;
            $newId = $stmt->insert_id;
        } else {
            $phone_type = $conn->real_escape_string($_POST['phone_type'] ?? 'smartphone');
            $brand = $conn->real_escape_string($_POST['brand'] ?? '');
            $model = $conn->real_escape_string($_POST['model'] ?? '');
            $imei = $conn->real_escape_string($_POST['imei'] ?? '');
            if ($brand === '' || $model === '') respond(["success" => false, "message" => "Brand and model are required"]);
            $stmt = $conn->prepare("INSERT INTO mobile_stock (phone_type,brand,model,imei,quantity,purchase_price,sale_price,reorder_level,supplier_id) VALUES (?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param("ssssiddii", $phone_type, $brand, $model, $imei, $qty, $pp, $sp, $rl, $supplier_id);
            $stmt->execute();
            $itemName = $brand . ' ' . $model;
            $newId = $stmt->insert_id;
        }

        if ($qty > 0 && $pp > 0) {
            $totalAmount = $qty * $pp;
            $paidAmount = 0;
            $dueAmount = $totalAmount;
            $date = date('Y-m-d');

            $stmtP = $conn->prepare("INSERT INTO purchase_records (supplier_id, source, item_name, quantity, unit_price, total_amount, paid_amount, due_amount, purchase_date, note, created_by) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
            $note = 'Stock purchase';
            $stmtP->bind_param("issiddddsss", $supplier_id, $module, $itemName, $qty, $pp, $totalAmount, $paidAmount, $dueAmount, $date, $note, $userName);
            $stmtP->execute();

            $conn->query("UPDATE suppliers SET due_amount = due_amount + $dueAmount WHERE id=$supplier_id");
        }
        respond(["success" => true, "message" => "Item added to stock successfully"]);
    }

    if ($action === 'update') {
        requirePermission($permPrefix . '_edit');
        $id = (int)($_POST['id'] ?? 0);
        $qty = (int)($_POST['quantity'] ?? 0);
        $pp = (float)($_POST['purchase_price'] ?? 0);
        $sp = (float)($_POST['sale_price'] ?? 0);
        $rl = (int)($_POST['reorder_level'] ?? 5);
        $supplier_id = (int)($_POST['supplier_id'] ?? 0);
        $category_id = (int)($_POST['category_id'] ?? 0);

        if ($module === 'accessories') {
            $model = $conn->real_escape_string($_POST['model'] ?? '');
            $stmt = $conn->prepare("UPDATE accessories_stock SET category_id=?,model=?,quantity=?,purchase_price=?,sale_price=?,reorder_level=?,supplier_id=? WHERE id=?");
            $stmt->bind_param("isiddiii", $category_id, $model, $qty, $pp, $sp, $rl, $supplier_id, $id);
        } elseif ($module === 'parts') {
            $model = $conn->real_escape_string($_POST['model'] ?? '');
            $stmt = $conn->prepare("UPDATE parts_stock SET category_id=?,model=?,quantity=?,purchase_price=?,sale_price=?,reorder_level=?,supplier_id=? WHERE id=?");
            $stmt->bind_param("isiddiii", $category_id, $model, $qty, $pp, $sp, $rl, $supplier_id, $id);
        } else {
            $phone_type = $conn->real_escape_string($_POST['phone_type'] ?? 'smartphone');
            $brand = $conn->real_escape_string($_POST['brand'] ?? '');
            $model = $conn->real_escape_string($_POST['model'] ?? '');
            $imei = $conn->real_escape_string($_POST['imei'] ?? '');
            $stmt = $conn->prepare("UPDATE mobile_stock SET phone_type=?,brand=?,model=?,imei=?,quantity=?,purchase_price=?,sale_price=?,reorder_level=?,supplier_id=? WHERE id=?");
            $stmt->bind_param("ssssiddiii", $phone_type, $brand, $model, $imei, $qty, $pp, $sp, $rl, $supplier_id, $id);
        }
        $stmt->execute();
        respond(["success" => true, "message" => "Item updated successfully"]);
    }

    if ($action === 'delete') {
        requirePermission($permPrefix . '_delete');
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM $table WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Item deleted successfully"]);
    }

    if ($action === 'sell') {
        requirePermission($permPrefix . '_sell');
        $id = (int)($_POST['id'] ?? 0);
        $sellQty = (int)($_POST['sell_qty'] ?? 0);
        $custName = $conn->real_escape_string($_POST['customer_name'] ?? '');
        $custPhone = $conn->real_escape_string($_POST['customer_phone'] ?? '');
        $overridePrice = ($_POST['sale_price'] ?? '') !== '' ? (float)$_POST['sale_price'] : null;
        $discount = (float)($_POST['discount'] ?? 0);
        $paidAmount = ($_POST['paid_amount'] ?? '') !== '' ? (float)$_POST['paid_amount'] : null;

        $res = $conn->query("SELECT * FROM $table WHERE id=$id");
        $item = $res->fetch_assoc();
        if (!$item) respond(["success" => false, "message" => "Item not found"]);
        if ($sellQty <= 0 || $sellQty > $item['quantity']) {
            respond(["success" => false, "message" => "Invalid quantity. Available: " . $item['quantity']]);
        }

        $unitPrice = $overridePrice !== null ? $overridePrice : (float)($item['sale_price'] ?? 0);
        if ($unitPrice <= 0) respond(["success" => false, "message" => "Please enter a sale price for this item"]);

        $itemName = $module === 'mobile' ? $item['brand'] . ' ' . $item['model'] : $item['model'];
        $grossAmount = $sellQty * $unitPrice;
        $totalAmount = $grossAmount - $discount;
        if ($totalAmount < 0) $totalAmount = 0;
        if ($paidAmount === null) $paidAmount = $totalAmount;
        if ($paidAmount > $totalAmount) $paidAmount = $totalAmount;
        $dueAmount = $totalAmount - $paidAmount;

        $newQty = $item['quantity'] - $sellQty;
        $conn->query("UPDATE $table SET quantity=$newQty WHERE id=$id");

        $date = date('Y-m-d');
        $stmt = $conn->prepare("INSERT INTO sale_records (source, stock_id, item_name, quantity, unit_price, total_amount, discount, paid_amount, due_amount, customer_name, customer_phone, sale_date, created_by) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sisidddddssss", $module, $id, $itemName, $sellQty, $unitPrice, $totalAmount, $discount, $paidAmount, $dueAmount, $custName, $custPhone, $date, $userName);
        $stmt->execute();
        $newId = $stmt->insert_id;

        if ($paidAmount > 0) {
            addPayment($conn, 'sale', $paidAmount, $custName, 'Sale: '.$itemName, 'sale_record', $newId, $date, $userName);
        }

        respond(["success" => true, "message" => "Sale recorded successfully", "txn_id" => $newId]);
    }
}

/* =========================================================
   CUSTOMERS
   ========================================================= */
if ($module === 'customer') {
    if ($action === 'list') {
        $res = $conn->query("SELECT * FROM customers ORDER BY id DESC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }
    if ($action === 'add') {
        $name = $conn->real_escape_string($_POST['name'] ?? '');
        $phone = $conn->real_escape_string($_POST['phone'] ?? '');
        $email = $conn->real_escape_string($_POST['email'] ?? '');
        $address = $conn->real_escape_string($_POST['address'] ?? '');
        if ($name === '' || $phone === '') respond(["success" => false, "message" => "Name and phone are required"]);
        $stmt = $conn->prepare("INSERT INTO customers (name,phone,email,address) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $phone, $email, $address);
        $stmt->execute();
        respond(["success" => true, "message" => "Customer added successfully", "id" => $stmt->insert_id]);
    }
    if ($action === 'update') {
        requirePermission('customers_manage');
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
        requirePermission('customers_manage');
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM customers WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Customer deleted successfully"]);
    }
}

/* =========================================================
   SUPPLIERS
   ========================================================= */
if ($module === 'supplier') {
    if ($action === 'list') {
        $res = $conn->query("SELECT * FROM suppliers ORDER BY name ASC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }
    if ($action === 'add') {
        $name = $conn->real_escape_string($_POST['name'] ?? '');
        $phone = $conn->real_escape_string($_POST['phone'] ?? '');
        $address = $conn->real_escape_string($_POST['address'] ?? '');
        if ($name === '') respond(["success" => false, "message" => "Supplier name is required"]);
        $stmt = $conn->prepare("INSERT INTO suppliers (name,phone,address,due_amount) VALUES (?,?,?,0)");
        $stmt->bind_param("sss", $name, $phone, $address);
        $stmt->execute();
        respond(["success" => true, "message" => "Supplier added successfully", "id" => $stmt->insert_id]);
    }
    if ($action === 'update') {
        requirePermission('suppliers_manage');
        $id = (int)($_POST['id'] ?? 0);
        $name = $conn->real_escape_string($_POST['name'] ?? '');
        $phone = $conn->real_escape_string($_POST['phone'] ?? '');
        $address = $conn->real_escape_string($_POST['address'] ?? '');
        $stmt = $conn->prepare("UPDATE suppliers SET name=?, phone=?, address=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $phone, $address, $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Supplier updated successfully"]);
    }
    if ($action === 'delete') {
        requirePermission('suppliers_manage');
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM suppliers WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Supplier deleted successfully"]);
    }
    if ($action === 'paydue') {
        requirePermission('suppliers_manage');
        $id = (int)($_POST['id'] ?? 0);
        $payAmount = (float)($_POST['amount'] ?? 0);
        $res = $conn->query("SELECT * FROM suppliers WHERE id=$id");
        $supplier = $res->fetch_assoc();
        if (!$supplier) respond(["success" => false, "message" => "Supplier not found"]);
        if ($payAmount <= 0 || $payAmount > $supplier['due_amount']) {
            respond(["success" => false, "message" => "Invalid amount. Due: " . $supplier['due_amount']]);
        }
        $conn->query("UPDATE suppliers SET due_amount = due_amount - $payAmount WHERE id=$id");
        $date = date('Y-m-d');
        addPayment($conn, 'purchase', $payAmount, $supplier['name'], 'Due payment to supplier', 'supplier_due', $id, $date, $userName);

        // Reflect the payment against oldest unpaid purchase records for this supplier
        $remaining = $payAmount;
        $prs = $conn->query("SELECT id, due_amount FROM purchase_records WHERE supplier_id=$id AND due_amount > 0 ORDER BY id ASC");
        while (($pr = $prs->fetch_assoc()) && $remaining > 0) {
            $apply = min($remaining, (float)$pr['due_amount']);
            $conn->query("UPDATE purchase_records SET paid_amount = paid_amount + $apply, due_amount = due_amount - $apply WHERE id=" . $pr['id']);
            $remaining -= $apply;
        }
        respond(["success" => true, "message" => "Payment recorded successfully"]);
    }
}

/* =========================================================
   PURCHASE RECORDS (view / edit / delete)
   ========================================================= */
if ($module === 'purchase') {
    if ($action === 'list') {
        $res = $conn->query("SELECT p.*, s.name AS supplier_name FROM purchase_records p LEFT JOIN suppliers s ON p.supplier_id=s.id ORDER BY p.purchase_date DESC, p.id DESC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }
    if ($action === 'update') {
        requirePermission('purchase_edit');
        $id = (int)($_POST['id'] ?? 0);
        $qty = (int)($_POST['quantity'] ?? 0);
        $unitPrice = (float)($_POST['unit_price'] ?? 0);
        $date = $conn->real_escape_string($_POST['purchase_date'] ?? date('Y-m-d'));
        $note = $conn->real_escape_string($_POST['note'] ?? '');

        $res = $conn->query("SELECT * FROM purchase_records WHERE id=$id");
        $old = $res->fetch_assoc();
        if (!$old) respond(["success" => false, "message" => "Purchase record not found"]);

        $newTotal = $qty * $unitPrice;
        $paidAmount = (float)$old['paid_amount'];
        if ($paidAmount > $newTotal) $paidAmount = $newTotal;
        $newDue = $newTotal - $paidAmount;
        $oldDue = (float)$old['due_amount'];
        $diff = $newDue - $oldDue;

        if ($old['supplier_id'] > 0 && $diff != 0) {
            $conn->query("UPDATE suppliers SET due_amount = due_amount + ($diff) WHERE id=" . $old['supplier_id']);
        }

        $stmt = $conn->prepare("UPDATE purchase_records SET quantity=?, unit_price=?, total_amount=?, due_amount=?, purchase_date=?, note=? WHERE id=?");
        $stmt->bind_param("iddssi", $qty, $unitPrice, $newTotal, $newDue, $date, $note, $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Purchase record updated successfully"]);
    }
    if ($action === 'delete') {
        requirePermission('purchase_delete');
        $id = (int)($_POST['id'] ?? 0);
        $res = $conn->query("SELECT * FROM purchase_records WHERE id=$id");
        $rec = $res->fetch_assoc();
        if ($rec && $rec['supplier_id'] > 0 && $rec['due_amount'] > 0) {
            $conn->query("UPDATE suppliers SET due_amount = due_amount - " . $rec['due_amount'] . " WHERE id=" . $rec['supplier_id']);
        }
        $stmt = $conn->prepare("DELETE FROM purchase_records WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Purchase record deleted successfully"]);
    }
}

/* =========================================================
   TECHNICIAN LIST
   ========================================================= */
if ($module === 'technician') {
    if ($action === 'list') {
        $res = $conn->query("SELECT id, full_name FROM users WHERE role='technician' ORDER BY full_name ASC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }
}

/* =========================================================
   SERVICE JOBS
   ========================================================= */
if ($module === 'job') {
    if ($action === 'list') {
        $filter = $_GET['status'] ?? 'all';
        $sql = "SELECT j.*, c.name AS customer_name, c.phone AS customer_phone FROM jobs j JOIN customers c ON j.customer_id = c.id";
        if (in_array($filter, ['received', 'diagnosing', 'repairing', 'ready', 'delivered'])) {
            $sql .= " WHERE j.status='" . $conn->real_escape_string($filter) . "'";
        }
        $sql .= " ORDER BY j.id DESC";
        $res = $conn->query($sql);
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }

    if ($action === 'add' || $action === 'update') {
        $isUpdate = ($action === 'update');
        requirePermission($isUpdate ? 'jobs_edit' : 'jobs_edit');
        $id = $isUpdate ? (int)($_POST['id'] ?? 0) : 0;
        $device = $conn->real_escape_string($_POST['device_model'] ?? '');
        $imei = $conn->real_escape_string($_POST['imei'] ?? '');
        $problem = $conn->real_escape_string($_POST['problem_description'] ?? '');
        $labor_cost = (float)($_POST['labor_cost'] ?? 0);
        $discount = (float)($_POST['discount'] ?? 0);
        $technician = $conn->real_escape_string($_POST['technician'] ?? '');
        $status = $conn->real_escape_string($_POST['status'] ?? 'received');
        $warranty = (int)($_POST['warranty_days'] ?? 0);

        $newParts = json_decode($_POST['parts_json'] ?? '[]', true);
        if (!is_array($newParts)) $newParts = [];

        $newQtyMap = [];
        foreach ($newParts as $p) {
            $pid = (int)($p['id'] ?? 0);
            $qty = (int)($p['qty'] ?? 0);
            if ($pid <= 0 || $qty <= 0) continue;
            $newQtyMap[$pid] = ($newQtyMap[$pid] ?? 0) + $qty;
        }

        $oldQtyMap = [];
        if ($isUpdate) {
            $oldRes = $conn->query("SELECT parts_used FROM jobs WHERE id=$id");
            $oldRow = $oldRes->fetch_assoc();
            if ($oldRow) {
                $oldParts = json_decode($oldRow['parts_used'] ?? '[]', true);
                if (is_array($oldParts)) {
                    foreach ($oldParts as $p) {
                        $pid = (int)($p['id'] ?? 0);
                        $qty = (int)($p['qty'] ?? 0);
                        if ($pid > 0) $oldQtyMap[$pid] = ($oldQtyMap[$pid] ?? 0) + $qty;
                    }
                }
            }
        }

        $allIds = array_unique(array_merge(array_keys($newQtyMap), array_keys($oldQtyMap)));
        $stockInfo = [];
        foreach ($allIds as $pid) {
            $sres = $conn->query("SELECT id, model, quantity, sale_price FROM parts_stock WHERE id=$pid");
            $srow = $sres->fetch_assoc();
            if ($srow) $stockInfo[$pid] = $srow;
        }

        foreach ($allIds as $pid) {
            $oldQty = $oldQtyMap[$pid] ?? 0;
            $newQty = $newQtyMap[$pid] ?? 0;
            $diff = $newQty - $oldQty;
            if ($diff > 0) {
                if (!isset($stockInfo[$pid])) respond(["success" => false, "message" => "A selected part no longer exists in stock"]);
                if ($stockInfo[$pid]['quantity'] < $diff) respond(["success" => false, "message" => "Not enough stock for " . $stockInfo[$pid]['model'] . ". Available: " . $stockInfo[$pid]['quantity']]);
            }
        }

        $partsCost = 0;
        $newPartsClean = [];
        foreach ($allIds as $pid) {
            $oldQty = $oldQtyMap[$pid] ?? 0;
            $newQty = $newQtyMap[$pid] ?? 0;
            $diff = $newQty - $oldQty;
            if ($diff !== 0 && isset($stockInfo[$pid])) {
                $conn->query("UPDATE parts_stock SET quantity = quantity - ($diff) WHERE id=$pid");
            }
            if ($newQty > 0 && isset($stockInfo[$pid])) {
                $unitPrice = (float)$stockInfo[$pid]['sale_price'];
                $partsCost += $unitPrice * $newQty;
                $newPartsClean[] = ["id" => $pid, "model" => $stockInfo[$pid]['model'], "qty" => $newQty, "unit_cost" => $unitPrice, "total" => $unitPrice * $newQty];
            }
        }
        $partsJsonFinal = json_encode($newPartsClean);
        $finalCost = $partsCost + $labor_cost - $discount;
        if ($finalCost < 0) $finalCost = 0;

        if (!$isUpdate) {
            $customer_id = (int)($_POST['customer_id'] ?? 0);
            if ($customer_id === 0 || $device === '') respond(["success" => false, "message" => "Customer and device are required"]);
            $stmt = $conn->prepare("INSERT INTO jobs (customer_id,device_model,imei,problem_description,parts_used,parts_cost,labor_cost,discount,final_cost,paid_amount,due_amount,status,technician) VALUES (?,?,?,?,?,?,?,?,?,0,?,?,?)");
            $stmt->bind_param("issssdddddss", $customer_id, $device, $imei, $problem, $partsJsonFinal, $partsCost, $labor_cost, $discount, $finalCost, $finalCost, $status, $technician);
            $stmt->execute();
            respond(["success" => true, "message" => "Job created successfully"]);
        } else {
            $res = $conn->query("SELECT paid_amount FROM jobs WHERE id=$id");
            $existing = $res->fetch_assoc();
            $alreadyPaid = $existing ? (float)$existing['paid_amount'] : 0;
            $newDue = $finalCost - $alreadyPaid;
            if ($newDue < 0) $newDue = 0;

            $stmt = $conn->prepare("UPDATE jobs SET device_model=?,imei=?,problem_description=?,parts_used=?,parts_cost=?,labor_cost=?,discount=?,final_cost=?,due_amount=?,status=?,warranty_days=?,technician=? WHERE id=?");
            $stmt->bind_param("ssssdddddsisi", $device, $imei, $problem, $partsJsonFinal, $partsCost, $labor_cost, $discount, $finalCost, $newDue, $status, $warranty, $technician, $id);
            $stmt->execute();
            respond(["success" => true, "message" => "Job updated successfully"]);
        }
    }

    if ($action === 'pay') {
        requirePermission('jobs_edit');
        $id = (int)($_POST['id'] ?? 0);
        $payAmount = (float)($_POST['amount'] ?? 0);
        $res = $conn->query("SELECT j.*, c.name AS customer_name FROM jobs j JOIN customers c ON j.customer_id=c.id WHERE j.id=$id");
        $job = $res->fetch_assoc();
        if (!$job) respond(["success" => false, "message" => "Job not found"]);
        if ($payAmount <= 0 || $payAmount > $job['due_amount']) {
            respond(["success" => false, "message" => "Invalid amount. Due: " . $job['due_amount']]);
        }
        $newPaid = $job['paid_amount'] + $payAmount;
        $newDue = $job['due_amount'] - $payAmount;
        $conn->query("UPDATE jobs SET paid_amount=$newPaid, due_amount=$newDue WHERE id=$id");
        $date = date('Y-m-d');
        addPayment($conn, 'sale', $payAmount, $job['customer_name'], 'Service payment: Repair '.$job['device_model'], 'job', $id, $date, $userName);
        respond(["success" => true, "message" => "Payment recorded successfully"]);
    }

    if ($action === 'delete') {
        requirePermission('jobs_delete');
        $id = (int)($_POST['id'] ?? 0);
        $res = $conn->query("SELECT parts_used FROM jobs WHERE id=$id");
        $row = $res->fetch_assoc();
        if ($row) {
            $parts = json_decode($row['parts_used'] ?? '[]', true);
            if (is_array($parts)) {
                foreach ($parts as $p) {
                    $pid = (int)($p['id'] ?? 0);
                    $qty = (int)($p['qty'] ?? 0);
                    if ($pid > 0 && $qty > 0) $conn->query("UPDATE parts_stock SET quantity = quantity + $qty WHERE id=$pid");
                }
            }
        }
        removePayments($conn, 'job', $id);
        $stmt = $conn->prepare("DELETE FROM jobs WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Job deleted successfully"]);
    }
}

/* =========================================================
   SALES
   ========================================================= */
if ($module === 'sale') {
    if ($action === 'list') {
        $res = $conn->query("SELECT * FROM sale_records ORDER BY sale_date DESC, id DESC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }
    if ($action === 'invoice') {
        $id = (int)($_GET['id'] ?? 0);
        $res = $conn->query("SELECT * FROM sale_records WHERE id=$id");
        $txn = $res->fetch_assoc();
        if (!$txn) respond(["success" => false, "message" => "Not found"]);
        $sres = $conn->query("SELECT setting_key, setting_value FROM settings");
        $settings = []; while ($s = $sres->fetch_assoc()) $settings[$s['setting_key']] = $s['setting_value'];
        respond(["success" => true, "data" => $txn, "settings" => $settings]);
    }
    if ($action === 'pay') {
        requirePermission('sales_edit');
        $id = (int)($_POST['id'] ?? 0);
        $payAmount = (float)($_POST['amount'] ?? 0);
        $res = $conn->query("SELECT * FROM sale_records WHERE id=$id");
        $sale = $res->fetch_assoc();
        if (!$sale) respond(["success" => false, "message" => "Sale record not found"]);
        if ($payAmount <= 0 || $payAmount > $sale['due_amount']) {
            respond(["success" => false, "message" => "Invalid amount. Due: " . $sale['due_amount']]);
        }
        $newPaid = $sale['paid_amount'] + $payAmount;
        $newDue = $sale['due_amount'] - $payAmount;
        $conn->query("UPDATE sale_records SET paid_amount=$newPaid, due_amount=$newDue WHERE id=$id");
        $date = date('Y-m-d');
        addPayment($conn, 'sale', $payAmount, $sale['customer_name'], 'Due payment: '.$sale['item_name'], 'sale_record', $id, $date, $userName);
        respond(["success" => true, "message" => "Payment recorded successfully"]);
    }
    if ($action === 'delete') {
        requirePermission('sales_delete');
        $id = (int)($_POST['id'] ?? 0);
        removePayments($conn, 'sale_record', $id);
        $stmt = $conn->prepare("DELETE FROM sale_records WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Sale record deleted"]);
    }
    if ($action === 'return') {
        requirePermission('sales_edit');
        $txnId = (int)($_POST['txn_id'] ?? 0);
        $res = $conn->query("SELECT * FROM sale_records WHERE id=$txnId");
        $txn = $res->fetch_assoc();
        if (!$txn) respond(["success" => false, "message" => "Sale entry not found"]);
        if (!isset($stockTables[$txn['source']]) || (int)$txn['stock_id'] <= 0) {
            respond(["success" => false, "message" => "This entry cannot be returned automatically."]);
        }
        $table = $stockTables[$txn['source']];
        $stockId = (int)$txn['stock_id'];
        $qty = (int)$txn['quantity'];
        $conn->query("UPDATE $table SET quantity = quantity + $qty WHERE id=$stockId");
        removePayments($conn, 'sale_record', $txnId);
        $stmt = $conn->prepare("DELETE FROM sale_records WHERE id=?");
        $stmt->bind_param("i", $txnId);
        $stmt->execute();
        respond(["success" => true, "message" => "Item returned and stock restored successfully"]);
    }
}

/* =========================================================
   EXPENSES
   ========================================================= */
if ($module === 'expense') {
    if ($action === 'list') {
        $res = $conn->query("SELECT * FROM payments WHERE type='expense' ORDER BY payment_date DESC, id DESC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }
    if ($action === 'add') {
        requirePermission('expenses_edit');
        $name = $conn->real_escape_string($_POST['item_name'] ?? '');
        $amount = (float)($_POST['amount'] ?? 0);
        $note = $conn->real_escape_string($_POST['note'] ?? '');
        $date = $conn->real_escape_string($_POST['txn_date'] ?? date('Y-m-d'));
        if ($name === '' || $amount <= 0) respond(["success" => false, "message" => "Description and amount are required"]);
        $stmt = $conn->prepare("INSERT INTO payments (type,amount,party_name,note,ref_type,ref_id,payment_date,created_by) VALUES ('expense',?,?,?,'',0,?,?)");
        $stmt->bind_param("dsss", $amount, $name, $date, $userName);
        $stmt->execute();
        respond(["success" => true, "message" => "Expense recorded successfully"]);
    }
    if ($action === 'update') {
        requirePermission('expenses_edit');
        $id = (int)($_POST['id'] ?? 0);
        $name = $conn->real_escape_string($_POST['item_name'] ?? '');
        $amount = (float)($_POST['amount'] ?? 0);
        $note = $conn->real_escape_string($_POST['note'] ?? '');
        $date = $conn->real_escape_string($_POST['txn_date'] ?? date('Y-m-d'));
        if ($name === '' || $amount <= 0) respond(["success" => false, "message" => "Description and amount are required"]);
        $stmt = $conn->prepare("UPDATE payments SET party_name=?, amount=?, note=?, payment_date=? WHERE id=? AND type='expense'");
        $stmt->bind_param("sdssi", $name, $amount, $note, $date, $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Expense updated successfully"]);
    }
    if ($action === 'delete') {
        requirePermission('expenses_delete');
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM payments WHERE id=? AND type='expense'");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Expense deleted successfully"]);
    }
}

/* =========================================================
   SETTINGS
   ========================================================= */
if ($module === 'settings') {
    if ($action === 'get') {
        $res = $conn->query("SELECT setting_key, setting_value FROM settings");
        $settings = []; while ($r = $res->fetch_assoc()) $settings[$r['setting_key']] = $r['setting_value'];
        respond(["success" => true, "data" => $settings]);
    }
    if ($action === 'update') {
        requireRole(['admin']);
        foreach (['shop_name', 'shop_address', 'shop_phone', 'currency_symbol', 'print_type'] as $key) {
            if (isset($_POST[$key])) {
                $val = $conn->real_escape_string($_POST[$key]);
                $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=?");
                $stmt->bind_param("sss", $key, $val, $val);
                $stmt->execute();
            }
        }
        respond(["success" => true, "message" => "Settings updated successfully"]);
    }
}

/* =========================================================
   STAFF / USERS (with permissions)
   ========================================================= */
if ($module === 'user') {
    requireRole(['admin']);
    if ($action === 'list') {
        $res = $conn->query("SELECT id, username, full_name, role, permissions FROM users ORDER BY id DESC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }
    if ($action === 'add') {
        $username = $conn->real_escape_string($_POST['username'] ?? '');
        $password = $conn->real_escape_string($_POST['password'] ?? '');
        $fullname = $conn->real_escape_string($_POST['full_name'] ?? '');
        $role = $conn->real_escape_string($_POST['role'] ?? 'cashier');
        $permsInput = json_decode($_POST['permissions'] ?? '[]', true);
        if (!is_array($permsInput)) $permsInput = [];
        $permsJson = $conn->real_escape_string(json_encode($permsInput));
        if ($username === '' || $password === '') respond(["success" => false, "message" => "Username and password are required"]);
        $stmt = $conn->prepare("INSERT INTO users (username,password,full_name,role,permissions) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $username, $password, $fullname, $role, $permsJson);
        if (!$stmt->execute()) respond(["success" => false, "message" => "Username already exists"]);
        respond(["success" => true, "message" => "Staff account created"]);
    }
    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $fullname = $conn->real_escape_string($_POST['full_name'] ?? '');
        $role = $conn->real_escape_string($_POST['role'] ?? 'cashier');
        $permsInput = json_decode($_POST['permissions'] ?? '[]', true);
        if (!is_array($permsInput)) $permsInput = [];
        $permsJson = json_encode($permsInput);
        $stmt = $conn->prepare("UPDATE users SET full_name=?, role=?, permissions=? WHERE id=?");
        $stmt->bind_param("sssi", $fullname, $role, $permsJson, $id);
        $stmt->execute();
        if (!empty($_POST['password'])) {
            $password = $conn->real_escape_string($_POST['password']);
            $stmt2 = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt2->bind_param("si", $password, $id);
            $stmt2->execute();
        }
        respond(["success" => true, "message" => "Staff account updated"]);
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)$_SESSION['user_id']) respond(["success" => false, "message" => "You cannot delete your own account"]);
        $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        respond(["success" => true, "message" => "Staff account deleted"]);
    }
}

/* =========================================================
   DASHBOARD
   ========================================================= */
if ($module === 'dashboard') {

    if ($action === 'summary') {
        $sum = function ($type) use ($conn) {
            $r = $conn->query("SELECT COALESCE(SUM(amount),0) t FROM payments WHERE type='$type'");
            return (float)$r->fetch_assoc()['t'];
        };
        $totalPurchase = $sum('purchase');
        $totalSale = $sum('sale');
        $totalExpense = $sum('expense');
        $profit = $totalSale - $totalPurchase - $totalExpense;

        $jobStats = $conn->query("SELECT status, COUNT(*) c FROM jobs GROUP BY status");
        $jobs = []; while ($r = $jobStats->fetch_assoc()) $jobs[$r['status']] = (int)$r['c'];

        $supplierDue = $conn->query("SELECT COALESCE(SUM(due_amount),0) t FROM suppliers");
        $totalSupplierDue = (float)$supplierDue->fetch_assoc()['t'];

        $customerDueSales = $conn->query("SELECT COALESCE(SUM(due_amount),0) t FROM sale_records WHERE due_amount > 0");
        $dueFromSales = (float)$customerDueSales->fetch_assoc()['t'];
        $customerDueJobs = $conn->query("SELECT COALESCE(SUM(due_amount),0) t FROM jobs WHERE due_amount > 0");
        $dueFromJobs = (float)$customerDueJobs->fetch_assoc()['t'];
        $totalCustomerDue = $dueFromSales + $dueFromJobs;

        // Total product profit (sum across all sale_records)
        $prof = $conn->query("SELECT source, item_name, quantity, total_amount FROM sale_records");
        $totalProfit = 0;
        while ($r = $prof->fetch_assoc()) {
            $unitCost = 0;
            $name = $r['item_name']; $source = $r['source']; $qty = (int)$r['quantity'];
            if ($source === 'accessories') {
                $cr = $conn->query("SELECT purchase_price FROM accessories_stock WHERE model='" . $conn->real_escape_string($name) . "' LIMIT 1");
                if ($crow = $cr->fetch_assoc()) $unitCost = (float)$crow['purchase_price'];
            } elseif ($source === 'parts') {
                $cr = $conn->query("SELECT purchase_price FROM parts_stock WHERE model='" . $conn->real_escape_string($name) . "' LIMIT 1");
                if ($crow = $cr->fetch_assoc()) $unitCost = (float)$crow['purchase_price'];
            } elseif ($source === 'mobile') {
                $cr = $conn->query("SELECT purchase_price FROM mobile_stock WHERE CONCAT(brand,' ',model)='" . $conn->real_escape_string($name) . "' LIMIT 1");
                if ($crow = $cr->fetch_assoc()) $unitCost = (float)$crow['purchase_price'];
            }
            $totalProfit += ((float)$r['total_amount']) - ($unitCost * $qty);
        }
        $totalIncome = $totalProfit - $totalCustomerDue;

        respond([
            "success" => true,
            "totalPurchase" => $totalPurchase,
            "totalSale" => $totalSale,
            "totalExpense" => $totalExpense,
            "profit" => $profit,
            "totalIncome" => $totalIncome,
            "jobStats" => $jobs,
            "totalSupplierDue" => $totalSupplierDue,
            "totalCustomerDue" => $totalCustomerDue
        ]);
    }

    if ($action === 'lowstock') {
        $lowStock = [];
        foreach (['accessories_stock' => 'Accessories', 'parts_stock' => 'Mobile Parts', 'mobile_stock' => 'Mobile'] as $tbl => $label) {
            $res = $conn->query("SELECT model, quantity, reorder_level FROM $tbl WHERE quantity <= reorder_level");
            while ($r = $res->fetch_assoc()) { $r['category'] = $label; $lowStock[] = $r; }
        }
        respond(["success" => true, "data" => $lowStock]);
    }

    if ($action === 'customerduelist') {
        $rows = [];
        $res = $conn->query("SELECT id, item_name, customer_name, customer_phone, due_amount, sale_date FROM sale_records WHERE due_amount > 0 ORDER BY sale_date DESC");
        while ($r = $res->fetch_assoc()) {
            $rows[] = ["source" => "sale", "id" => $r['id'], "item_name" => $r['item_name'], "customer_name" => $r['customer_name'], "customer_phone" => $r['customer_phone'], "due_amount" => $r['due_amount'], "date" => $r['sale_date']];
        }
        $res2 = $conn->query("SELECT j.id, j.device_model, c.name AS customer_name, c.phone AS customer_phone, j.due_amount, j.updated_at FROM jobs j JOIN customers c ON j.customer_id=c.id WHERE j.due_amount > 0");
        while ($r = $res2->fetch_assoc()) {
            $rows[] = ["source" => "job", "id" => $r['id'], "item_name" => "Repair: " . $r['device_model'], "customer_name" => $r['customer_name'], "customer_phone" => $r['customer_phone'], "due_amount" => $r['due_amount'], "date" => date('Y-m-d', strtotime($r['updated_at']))];
        }
        usort($rows, function($a,$b){ return strtotime($b['date']) <=> strtotime($a['date']); });
        respond(["success" => true, "data" => $rows]);
    }

    if ($action === 'supplierduelist') {
        $res = $conn->query("SELECT id, name, phone, due_amount FROM suppliers WHERE due_amount > 0 ORDER BY due_amount DESC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }

    if ($action === 'chart') {
        $period = $_GET['period'] ?? 'week';
        $labels = []; $sale = []; $purchase = []; $expense = [];

        if ($period === 'today') {
            $labels = ['Today'];
            foreach (['sale', 'purchase', 'expense'] as $t) {
                $r = $conn->query("SELECT COALESCE(SUM(amount),0) t FROM payments WHERE type='$t' AND payment_date=CURDATE()");
                $val = (float)$r->fetch_assoc()['t'];
                if ($t == 'sale') $sale[] = $val;
                if ($t == 'purchase') $purchase[] = $val;
                if ($t == 'expense') $expense[] = $val;
            }
        } elseif ($period === 'month') {
            for ($w = 4; $w >= 0; $w--) {
                $startOffset = $w * 7 + 6;
                $endOffset = $w * 7;
                $labels[] = "Week " . (5 - $w);
                foreach (['sale', 'purchase', 'expense'] as $t) {
                    $r = $conn->query("SELECT COALESCE(SUM(amount),0) t FROM payments WHERE type='$t' AND payment_date BETWEEN DATE_SUB(CURDATE(), INTERVAL $startOffset DAY) AND DATE_SUB(CURDATE(), INTERVAL $endOffset DAY)");
                    $val = (float)$r->fetch_assoc()['t'];
                    if ($t == 'sale') $sale[] = $val;
                    if ($t == 'purchase') $purchase[] = $val;
                    if ($t == 'expense') $expense[] = $val;
                }
            }
        } else {
            for ($i = 6; $i >= 0; $i--) {
                $date = date('Y-m-d', strtotime("-$i day"));
                $labels[] = date('M d', strtotime($date));
                foreach (['sale', 'purchase', 'expense'] as $t) {
                    $r = $conn->query("SELECT COALESCE(SUM(amount),0) t FROM payments WHERE type='$t' AND payment_date='$date'");
                    $val = (float)$r->fetch_assoc()['t'];
                    if ($t == 'sale') $sale[] = $val;
                    if ($t == 'purchase') $purchase[] = $val;
                    if ($t == 'expense') $expense[] = $val;
                }
            }
        }
        respond(["success" => true, "labels" => $labels, "sale" => $sale, "purchase" => $purchase, "expense" => $expense]);
    }

    if ($action === 'salesbyuser') {
        $res = $conn->query("SELECT created_by, SUM(amount) total FROM payments WHERE type='sale' AND created_by != '' GROUP BY created_by ORDER BY total DESC");
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }

    if ($action === 'productprofit') {
        $res = $conn->query("SELECT source, item_name, quantity, total_amount FROM sale_records");
        $agg = [];
        while ($r = $res->fetch_assoc()) {
            $name = $r['item_name']; $source = $r['source'];
            $qty = (int)$r['quantity']; $amount = (float)$r['total_amount'];
            $unitCost = 0;
            if ($source === 'accessories') {
                $cr = $conn->query("SELECT purchase_price FROM accessories_stock WHERE model='" . $conn->real_escape_string($name) . "' LIMIT 1");
                if ($crow = $cr->fetch_assoc()) $unitCost = (float)$crow['purchase_price'];
            } elseif ($source === 'parts') {
                $cr = $conn->query("SELECT purchase_price FROM parts_stock WHERE model='" . $conn->real_escape_string($name) . "' LIMIT 1");
                if ($crow = $cr->fetch_assoc()) $unitCost = (float)$crow['purchase_price'];
            } elseif ($source === 'mobile') {
                $cr = $conn->query("SELECT purchase_price FROM mobile_stock WHERE CONCAT(brand,' ',model)='" . $conn->real_escape_string($name) . "' LIMIT 1");
                if ($crow = $cr->fetch_assoc()) $unitCost = (float)$crow['purchase_price'];
            }
            $cost = $unitCost * $qty;
            $profit = $amount - $cost;
            if (!isset($agg[$name])) $agg[$name] = ['qty' => 0, 'revenue' => 0, 'profit' => 0];
            $agg[$name]['qty'] += $qty;
            $agg[$name]['revenue'] += $amount;
            $agg[$name]['profit'] += $profit;
        }
        $rows = [];
        foreach ($agg as $name => $v) $rows[] = ['item_name' => $name, 'qty' => $v['qty'], 'revenue' => $v['revenue'], 'profit' => $v['profit']];
        usort($rows, function ($a, $b) { return $b['profit'] <=> $a['profit']; });
        $rows = array_slice($rows, 0, 8);
        respond(["success" => true, "data" => $rows]);
    }
}

/* =========================================================
   REPORTS
   ========================================================= */
if ($module === 'reports') {
    requireRole(['admin']);
    if ($action === 'topselling') {
        $from = $_GET['from'] ?? date('Y-m-01');
        $to = $_GET['to'] ?? date('Y-m-d');
        $stmt = $conn->prepare("SELECT item_name, SUM(quantity) qty, SUM(total_amount) total FROM sale_records WHERE sale_date BETWEEN ? AND ? GROUP BY item_name ORDER BY total DESC LIMIT 10");
        $stmt->bind_param("ss", $from, $to);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = []; while ($r = $res->fetch_assoc()) $rows[] = $r;
        respond(["success" => true, "data" => $rows]);
    }
}

respond(["success" => false, "message" => "Invalid request"]);