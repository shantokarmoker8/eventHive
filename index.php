<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$fullName = htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']);
$role = $_SESSION['role'] ?? 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mobile Service POS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
:root{
  --blue:#3b6ef5; --blue-dark:#2f5be0; --blue-light:#eef4ff; --blue-soft:#dbe8ff;
  --green:#16a34a; --green-light:#eafbf0;
  --red:#dc2626; --red-light:#fef2f2;
  --amber:#d97706; --amber-light:#fffaeb;
  --purple:#9333ea; --purple-light:#f3e8ff;
  --ink:#1a1f2b; --gray:#6b7280; --border:#e7ebf3; --bg:#fafbfd; --card:#ffffff;
  --radius:16px;
}
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:var(--bg);color:var(--ink);overflow-x:hidden;}
.icon{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0;}

#loadbar{position:fixed;top:0;left:0;height:3px;background:var(--blue);width:0;z-index:9999;transition:width .3s;}

.app{display:flex;min-height:100vh;}
.sidebar{
  width:250px;background:#fff;border-right:1px solid var(--border);padding:22px 14px;
  position:fixed;height:100vh;top:0;left:0;display:flex;flex-direction:column;gap:3px;
  transition:transform .3s ease;z-index:100;overflow-y:auto;
}
.brand{display:flex;align-items:center;gap:10px;padding:6px 10px 22px;font-weight:600;font-size:16px;}
.brand-icon{width:36px;height:36px;border-radius:10px;background:var(--blue-light);color:var(--blue);display:flex;align-items:center;justify-content:center;}
.nav-group-label{font-size:11px;color:#a3acbb;text-transform:uppercase;letter-spacing:.5px;padding:14px 12px 6px;font-weight:600;}
.nav-item{
  display:flex;align-items:center;gap:11px;padding:10px 12px;border-radius:10px;
  color:#4b5563;text-decoration:none;cursor:pointer;font-size:13.8px;transition:.2s;font-weight:500;
}
.nav-item:hover{background:var(--blue-light);color:var(--blue);}
.nav-item.active{background:var(--blue);color:#fff;}
.sidebar-footer{margin-top:auto;padding-top:14px;border-top:1px solid var(--border);}
.user-box{display:flex;align-items:center;gap:10px;font-size:13px;padding:8px 10px;}
.avatar{width:34px;height:34px;border-radius:10px;background:var(--blue);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:600;font-size:13px;}
.user-meta small{color:var(--gray);font-size:11px;text-transform:capitalize;}
.logout-link{display:flex;align-items:center;gap:10px;padding:9px 12px;color:var(--red);text-decoration:none;font-size:13px;margin-top:4px;border-radius:10px;transition:.2s;font-weight:500;}
.logout-link:hover{background:var(--red-light);}

.main{margin-left:250px;flex:1;padding:26px 32px;transition:.3s;}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;}
.topbar h1{font-size:21px;font-weight:600;}
.topbar .sub{color:var(--gray);font-size:13px;margin-top:2px;}
.menu-btn{display:none;background:#fff;border:1px solid var(--border);border-radius:10px;padding:8px;cursor:pointer;}
.overlay{display:none;position:fixed;inset:0;background:rgba(26,31,43,.35);z-index:90;}
.icon-btn-top{width:38px;height:38px;border-radius:10px;border:1px solid var(--border);background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--gray);transition:.2s;}
.icon-btn-top:hover{background:var(--blue-light);color:var(--blue);border-color:var(--blue-soft);}

.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:22px;}
.stat-card{background:var(--card);border-radius:var(--radius);padding:20px;box-shadow:0 1px 3px rgba(26,31,43,.04);display:flex;justify-content:space-between;align-items:flex-start;border:1px solid var(--border);}
.stat-card .info p{color:var(--gray);font-size:12.5px;margin-bottom:6px;font-weight:500;}
.stat-card .info h3{font-size:22px;font-weight:600;}
.stat-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;}
.i-blue{background:var(--blue-light);color:var(--blue);}
.i-green{background:var(--green-light);color:var(--green);}
.i-red{background:var(--red-light);color:var(--red);}
.i-amber{background:var(--amber-light);color:var(--amber);}

.panel{background:var(--card);border-radius:var(--radius);padding:22px;box-shadow:0 1px 3px rgba(26,31,43,.04);border:1px solid var(--border);margin-bottom:20px;}
.panel h2{font-size:15.5px;font-weight:600;margin-bottom:16px;display:flex;align-items:center;gap:9px;}
.two-col{display:grid;grid-template-columns:1.6fr 1fr;gap:18px;}
.chart-wrap{height:270px;}

.job-status-row{display:flex;gap:10px;flex-wrap:wrap;}
.job-pill{flex:1;min-width:80px;background:var(--bg);border:1px solid var(--border);border-radius:12px;padding:12px;text-align:center;}
.job-pill span{display:block;font-size:20px;font-weight:600;margin-bottom:2px;}
.job-pill small{color:var(--gray);font-size:10.5px;text-transform:capitalize;}

.low-stock-item{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);font-size:13px;}
.low-stock-item:last-child{border:none;}
.low-tag{background:var(--red-light);color:var(--red);padding:3px 8px;border-radius:6px;font-size:11px;font-weight:600;}

.section-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;gap:12px;flex-wrap:wrap;}
.search-box{position:relative;flex:1;min-width:180px;max-width:280px;}
.search-box .icon{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--gray);width:16px;height:16px;}
.search-box input{width:100%;padding:9px 12px 9px 36px;border:1.5px solid var(--border);border-radius:10px;font-size:13px;outline:none;background:var(--bg);transition:.2s;}
.search-box input:focus{border-color:var(--blue);background:#fff;}

.btn{display:flex;align-items:center;gap:7px;background:var(--blue);color:#fff;border:none;padding:10px 16px;border-radius:10px;cursor:pointer;font-size:13.5px;font-weight:600;transition:.2s;white-space:nowrap;}
.btn:hover{background:var(--blue-dark);transform:translateY(-1px);}
.btn.outline{background:#fff;color:var(--gray);border:1.5px solid var(--border);}
.btn.outline:hover{border-color:var(--blue);color:var(--blue);background:var(--blue-light);}
.btn.danger{background:var(--red);}
.btn.danger:hover{background:#c31818;}

.table-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;font-size:13.5px;}
thead th{text-align:left;color:var(--gray);font-weight:600;padding:10px 12px;border-bottom:1.5px solid var(--border);white-space:nowrap;font-size:12px;text-transform:uppercase;letter-spacing:.3px;}
tbody td{padding:12px;border-bottom:1px solid var(--border);white-space:nowrap;}
tbody tr{transition:.15s;}
tbody tr:hover{background:var(--bg);}
.badge{padding:4px 10px;border-radius:8px;font-size:11.5px;font-weight:600;}
.badge.sale{background:var(--green-light);color:var(--green);}
.badge.purchase{background:var(--blue-light);color:var(--blue);}
.badge.expense{background:var(--red-light);color:var(--red);}
.badge.received{background:#f1f5f9;color:#475569;}
.badge.diagnosing{background:var(--amber-light);color:var(--amber);}
.badge.repairing{background:var(--blue-light);color:var(--blue);}
.badge.ready{background:var(--purple-light);color:var(--purple);}
.badge.delivered{background:var(--green-light);color:var(--green);}
.badge.admin{background:var(--blue-light);color:var(--blue);}
.badge.technician{background:var(--amber-light);color:var(--amber);}
.badge.cashier{background:var(--green-light);color:var(--green);}
.action-btns{display:flex;gap:6px;}
.icon-btn{width:32px;height:32px;border-radius:9px;border:1px solid var(--border);background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--gray);transition:.2s;}
.icon-btn:hover{background:var(--blue-light);color:var(--blue);}
.icon-btn.del:hover{color:var(--red);background:var(--red-light);}

.filter-tabs{display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;}
.filter-tab{padding:8px 15px;border-radius:9px;border:1.5px solid var(--border);background:#fff;cursor:pointer;font-size:12.5px;color:var(--gray);font-weight:500;transition:.2s;}
.filter-tab.active{background:var(--blue);color:#fff;border-color:var(--blue);}

.modal-bg{display:none;position:fixed;inset:0;background:rgba(26,31,43,.45);z-index:200;align-items:center;justify-content:center;padding:16px;}
.modal{background:#fff;border-radius:20px;padding:26px;width:100%;max-width:460px;max-height:88vh;overflow-y:auto;}
.modal h3{margin-bottom:18px;font-size:17px;font-weight:600;}
.field{margin-bottom:14px;}
.field label{display:block;font-size:12px;color:var(--gray);margin-bottom:6px;font-weight:500;}
.field input,.field select,.field textarea{width:100%;padding:10px 12px;border:1.5px solid var(--border);border-radius:10px;font-size:13.8px;outline:none;transition:.2s;background:var(--bg);}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--blue);background:#fff;box-shadow:0 0 0 4px var(--blue-light);}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.modal-actions{display:flex;gap:10px;margin-top:18px;}
.modal-actions .btn{flex:1;justify-content:center;}

.empty{text-align:center;padding:40px 10px;color:var(--gray);font-size:13.5px;}
.tab-content{display:none;}
.tab-content.active{display:block;}

@media(max-width:1024px){ .grid{grid-template-columns:repeat(2,1fr);} .two-col{grid-template-columns:1fr;} }
@media(max-width:768px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;padding:18px;}
  .menu-btn{display:flex;}
  .grid{grid-template-columns:1fr;}
  .overlay.show{display:block;}
  .field-row{grid-template-columns:1fr;}
}
</style>
</head>
<body>
<div id="loadbar"></div>

<div class="app">
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <div class="brand-icon"><svg class="icon" style="width:20px;height:20px"><use href="#icon-phone"/></svg></div>
      Mobile Service POS
    </div>

    <div class="nav-item active" data-tab="dashboard"><svg class="icon"><use href="#icon-grid"/></svg> Dashboard</div>

    <div class="nav-group-label">Repair Jobs</div>
    <div class="nav-item" data-tab="jobs"><svg class="icon"><use href="#icon-tool"/></svg> Service Jobs</div>
    <div class="nav-item" data-tab="customers"><svg class="icon"><use href="#icon-users"/></svg> Customers</div>

    <div class="nav-group-label">Inventory</div>
    <div class="nav-item" data-tab="lcd"><svg class="icon"><use href="#icon-display"/></svg> LCD Stock</div>
    <div class="nav-item" data-tab="backcover"><svg class="icon"><use href="#icon-cover"/></svg> Back Cover Stock</div>
    <div class="nav-item" data-tab="accessories"><svg class="icon"><use href="#icon-plug"/></svg> Accessories Stock</div>
    <?php if($role==='admin'): ?>
    <div class="nav-item" data-tab="suppliers"><svg class="icon"><use href="#icon-truck"/></svg> Suppliers</div>
    <?php endif; ?>

    <div class="nav-group-label">Finance</div>
    <div class="nav-item" data-tab="transaction"><svg class="icon"><use href="#icon-exchange"/></svg> Purchase / Sale / Expense</div>
    <?php if($role==='admin'): ?>
    <div class="nav-item" data-tab="reports"><svg class="icon"><use href="#icon-chart"/></svg> Reports</div>
    <?php endif; ?>

    <?php if($role==='admin'): ?>
    <div class="nav-group-label">Administration</div>
    <div class="nav-item" data-tab="staff"><svg class="icon"><use href="#icon-shield"/></svg> Staff Accounts</div>
    <div class="nav-item" onclick="window.open('backup.php','_blank')"><svg class="icon"><use href="#icon-download"/></svg> Backup Database</div>
    <?php endif; ?>

    <div class="sidebar-footer">
      <div class="user-box">
        <div class="avatar"><?php echo strtoupper(substr($fullName,0,1)); ?></div>
        <div class="user-meta"><?php echo $fullName; ?><br><small><?php echo htmlspecialchars($role); ?></small></div>
      </div>
      <a href="logout.php" class="logout-link"><svg class="icon" style="width:15px;height:15px"><use href="#icon-logout"/></svg> Sign Out</a>
    </div>
  </aside>
  <div class="overlay" id="overlay"></div>

  <main class="main">
    <div class="topbar">
      <div style="display:flex;align-items:center;gap:12px;">
        <button class="menu-btn" id="menuBtn"><svg class="icon"><use href="#icon-menu"/></svg></button>
        <div><h1 id="pageTitle">Dashboard</h1><div class="sub" id="pageSub">Overview of your workshop</div></div>
      </div>
      <button class="icon-btn-top" onclick="location.reload()"><svg class="icon"><use href="#icon-refresh"/></svg></button>
    </div>

    <!-- DASHBOARD -->
    <section class="tab-content active" id="tab-dashboard">
      <div class="grid" id="statsGrid"></div>
      <div class="two-col">
        <div class="panel">
          <h2><svg class="icon"><use href="#icon-chart"/></svg> Last 7 Days Overview</h2>
          <div class="chart-wrap"><canvas id="mainChart"></canvas></div>
        </div>
        <div class="panel">
          <h2><svg class="icon"><use href="#icon-tool"/></svg> Job Status</h2>
          <div class="job-status-row" id="jobStatusRow"></div>
          <h2 style="margin-top:20px;"><svg class="icon"><use href="#icon-alert"/></svg> Low Stock Alerts</h2>
          <div id="lowStockList"></div>
        </div>
      </div>
    </section>

    <!-- LCD -->
    <section class="tab-content" id="tab-lcd">
      <div class="panel">
        <div class="section-head">
          <h2 style="margin:0;"><svg class="icon"><use href="#icon-display"/></svg> LCD Stock List</h2>
          <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search model..." oninput="filterTable('lcdBody', this.value)"></div>
          <button class="btn" onclick="openStockModal('lcd')"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Item</button>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Model</th><th>Quantity</th><th>Purchase Price</th><th>Sale Price</th><th>Reorder Level</th><th>Action</th></tr></thead>
          <tbody id="lcdBody"></tbody>
        </table></div>
      </div>
    </section>

    <!-- BACK COVER -->
    <section class="tab-content" id="tab-backcover">
      <div class="panel">
        <div class="section-head">
          <h2 style="margin:0;"><svg class="icon"><use href="#icon-cover"/></svg> Back Cover Stock List</h2>
          <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search model..." oninput="filterTable('backcoverBody', this.value)"></div>
          <button class="btn" onclick="openStockModal('backcover')"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Item</button>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Model</th><th>Quantity</th><th>Purchase Price</th><th>Sale Price</th><th>Reorder Level</th><th>Action</th></tr></thead>
          <tbody id="backcoverBody"></tbody>
        </table></div>
      </div>
    </section>

    <!-- ACCESSORIES -->
    <section class="tab-content" id="tab-accessories">
      <div class="panel">
        <div class="section-head">
          <h2 style="margin:0;"><svg class="icon"><use href="#icon-plug"/></svg> Accessories Stock List</h2>
          <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search name..." oninput="filterTable('accessoriesBody', this.value)"></div>
          <button class="btn" onclick="openStockModal('accessories')"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Item</button>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Name</th><th>Quantity</th><th>Purchase Price</th><th>Sale Price</th><th>Reorder Level</th><th>Action</th></tr></thead>
          <tbody id="accessoriesBody"></tbody>
        </table></div>
      </div>
    </section>

    <!-- SERVICE JOBS -->
    <section class="tab-content" id="tab-jobs">
      <div class="panel">
        <div class="section-head">
          <h2 style="margin:0;"><svg class="icon"><use href="#icon-tool"/></svg> Repair / Service Jobs</h2>
          <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search device or IMEI..." oninput="filterTable('jobsBody', this.value)"></div>
          <button class="btn" onclick="openJobModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> New Job</button>
        </div>
        <div class="filter-tabs">
          <div class="filter-tab active" data-jobfilter="all">All</div>
          <div class="filter-tab" data-jobfilter="received">Received</div>
          <div class="filter-tab" data-jobfilter="diagnosing">Diagnosing</div>
          <div class="filter-tab" data-jobfilter="repairing">Repairing</div>
          <div class="filter-tab" data-jobfilter="ready">Ready</div>
          <div class="filter-tab" data-jobfilter="delivered">Delivered</div>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Customer</th><th>Device</th><th>IMEI</th><th>Problem</th><th>Status</th><th>Est. Cost</th><th>Final Cost</th><th>Technician</th><th>Action</th></tr></thead>
          <tbody id="jobsBody"></tbody>
        </table></div>
      </div>
    </section>

    <!-- CUSTOMERS -->
    <section class="tab-content" id="tab-customers">
      <div class="panel">
        <div class="section-head">
          <h2 style="margin:0;"><svg class="icon"><use href="#icon-users"/></svg> Customers</h2>
          <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search name or phone..." oninput="filterTable('customersBody', this.value)"></div>
          <button class="btn" onclick="openCustomerModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Customer</button>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Address</th><th>Action</th></tr></thead>
          <tbody id="customersBody"></tbody>
        </table></div>
      </div>
    </section>

    <?php if($role==='admin'): ?>
    <!-- SUPPLIERS -->
    <section class="tab-content" id="tab-suppliers">
      <div class="panel">
        <div class="section-head">
          <h2 style="margin:0;"><svg class="icon"><use href="#icon-truck"/></svg> Suppliers</h2>
          <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search supplier..." oninput="filterTable('suppliersBody', this.value)"></div>
          <button class="btn" onclick="openSupplierModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Supplier</button>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Address</th><th>Due Amount</th><th>Action</th></tr></thead>
          <tbody id="suppliersBody"></tbody>
        </table></div>
      </div>
    </section>
    <?php endif; ?>

    <!-- TRANSACTION -->
    <section class="tab-content" id="tab-transaction">
      <div class="panel">
        <div class="section-head">
          <h2 style="margin:0;"><svg class="icon"><use href="#icon-exchange"/></svg> Purchase / Sale / Expense Ledger</h2>
          <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search item..." oninput="filterTable('txnBody', this.value)"></div>
          <button class="btn" onclick="openTxnModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> New Entry</button>
        </div>
        <div class="filter-tabs">
          <div class="filter-tab active" data-filter="all">All</div>
          <div class="filter-tab" data-filter="purchase">Purchase</div>
          <div class="filter-tab" data-filter="sale">Sale</div>
          <div class="filter-tab" data-filter="expense">Expense</div>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Date</th><th>Type</th><th>Item</th><th>Qty</th><th>Amount</th><th>Note</th><th>Action</th></tr></thead>
          <tbody id="txnBody"></tbody>
        </table></div>
      </div>
    </section>

    <?php if($role==='admin'): ?>
    <!-- REPORTS -->
    <section class="tab-content" id="tab-reports">
      <div class="panel">
        <h2><svg class="icon"><use href="#icon-chart"/></svg> Top Selling Items</h2>
        <div class="field-row" style="margin-bottom:16px;">
          <div class="field"><label>From Date</label><input type="date" id="reportFrom"></div>
          <div class="field"><label>To Date</label><input type="date" id="reportTo"></div>
        </div>
        <button class="btn" onclick="loadTopSelling()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-search"/></svg> Generate Report</button>
        <div class="table-wrap" style="margin-top:18px;"><table>
          <thead><tr><th>Item Name</th><th>Quantity Sold</th><th>Total Revenue</th></tr></thead>
          <tbody id="reportBody"></tbody>
        </table></div>
      </div>
      <div class="panel">
        <h2><svg class="icon"><use href="#icon-download"/></svg> Export Data</h2>
        <button class="btn outline" onclick="exportCSV('transaction')"><svg class="icon" style="width:14px;height:14px"><use href="#icon-download"/></svg> Export Transactions (CSV)</button>
      </div>
    </section>

    <!-- STAFF -->
    <section class="tab-content" id="tab-staff">
      <div class="panel">
        <div class="section-head">
          <h2 style="margin:0;"><svg class="icon"><use href="#icon-shield"/></svg> Staff Accounts</h2>
          <button class="btn" onclick="openStaffModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Staff</button>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Username</th><th>Full Name</th><th>Role</th><th>Action</th></tr></thead>
          <tbody id="staffBody"></tbody>
        </table></div>
      </div>
    </section>
    <?php endif; ?>
  </main>
</div>

<!-- STOCK MODAL -->
<div class="modal-bg" id="stockModalBg">
  <div class="modal">
    <h3 id="stockModalTitle">Add New Item</h3>
    <form id="stockForm">
      <input type="hidden" id="stockId"><input type="hidden" id="stockModule">
      <div class="field"><label id="stockNameLabel">Model / Name</label><input type="text" id="stockModel" required></div>
      <div class="field-row">
        <div class="field"><label>Quantity</label><input type="number" id="stockQty" required></div>
        <div class="field"><label>Reorder Level</label><input type="number" id="stockReorder" value="5" required></div>
      </div>
      <div class="field-row">
        <div class="field"><label>Purchase Price</label><input type="number" step="0.01" id="stockPurchase" required></div>
        <div class="field"><label>Sale Price</label><input type="number" step="0.01" id="stockSale" required></div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('stockModalBg')">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- CUSTOMER MODAL -->
<div class="modal-bg" id="customerModalBg">
  <div class="modal">
    <h3 id="customerModalTitle">Add Customer</h3>
    <form id="customerForm">
      <input type="hidden" id="customerId">
      <div class="field"><label>Full Name</label><input type="text" id="customerName" required></div>
      <div class="field"><label>Phone</label><input type="text" id="customerPhone" required></div>
      <div class="field"><label>Email (optional)</label><input type="email" id="customerEmail"></div>
      <div class="field"><label>Address (optional)</label><textarea id="customerAddress" rows="2"></textarea></div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('customerModalBg')">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- SUPPLIER MODAL -->
<div class="modal-bg" id="supplierModalBg">
  <div class="modal">
    <h3 id="supplierModalTitle">Add Supplier</h3>
    <form id="supplierForm">
      <input type="hidden" id="supplierId">
      <div class="field"><label>Supplier Name</label><input type="text" id="supplierName" required></div>
      <div class="field-row">
        <div class="field"><label>Phone</label><input type="text" id="supplierPhone"></div>
        <div class="field"><label>Due Amount</label><input type="number" step="0.01" id="supplierDue" value="0"></div>
      </div>
      <div class="field"><label>Email (optional)</label><input type="email" id="supplierEmail"></div>
      <div class="field"><label>Address (optional)</label><textarea id="supplierAddress" rows="2"></textarea></div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('supplierModalBg')">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- JOB MODAL -->
<div class="modal-bg" id="jobModalBg">
  <div class="modal">
    <h3 id="jobModalTitle">New Service Job</h3>
    <form id="jobForm">
      <input type="hidden" id="jobId">
      <div class="field"><label>Customer</label>
        <select id="jobCustomer" required></select>
      </div>
      <div class="field-row">
        <div class="field"><label>Device Model</label><input type="text" id="jobDevice" required></div>
        <div class="field"><label>IMEI</label><input type="text" id="jobImei"></div>
      </div>
      <div class="field"><label>Problem Description</label><textarea id="jobProblem" rows="2" required></textarea></div>
      <div class="field" id="jobPartsField" style="display:none;"><label>Parts Used</label><input type="text" id="jobParts" placeholder="e.g. LCD, Battery"></div>
      <div class="field-row">
        <div class="field"><label>Estimated Cost</label><input type="number" step="0.01" id="jobEstimate" required></div>
        <div class="field" id="jobFinalField" style="display:none;"><label>Final Cost</label><input type="number" step="0.01" id="jobFinal"></div>
      </div>
      <div class="field-row">
        <div class="field" id="jobStatusField" style="display:none;"><label>Status</label>
          <select id="jobStatus">
            <option value="received">Received</option>
            <option value="diagnosing">Diagnosing</option>
            <option value="repairing">Repairing</option>
            <option value="ready">Ready</option>
            <option value="delivered">Delivered</option>
          </select>
        </div>
        <div class="field" id="jobWarrantyField" style="display:none;"><label>Warranty (Days)</label><input type="number" id="jobWarranty" value="0"></div>
      </div>
      <div class="field"><label>Technician</label><input type="text" id="jobTechnician"></div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('jobModalBg')">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- TRANSACTION MODAL -->
<div class="modal-bg" id="txnModalBg">
  <div class="modal">
    <h3>New Ledger Entry</h3>
    <form id="txnForm">
      <div class="field-row">
        <div class="field"><label>Type</label>
          <select id="txnType">
            <option value="sale">Sale</option><option value="purchase">Purchase</option><option value="expense">Expense</option>
          </select>
        </div>
        <div class="field"><label>Category</label>
          <select id="txnSource">
            <option value="lcd">LCD</option><option value="backcover">Back Cover</option><option value="accessories">Accessories</option><option value="other">Other</option>
          </select>
        </div>
      </div>
      <div class="field"><label>Item / Description</label><input type="text" id="txnName" required></div>
      <div class="field-row">
        <div class="field"><label>Quantity</label><input type="number" id="txnQty" value="1" required></div>
        <div class="field"><label>Amount</label><input type="number" step="0.01" id="txnAmount" required></div>
      </div>
      <div class="field"><label>Date</label><input type="date" id="txnDate" required></div>
      <div class="field"><label>Note (optional)</label><textarea id="txnNote" rows="2"></textarea></div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('txnModalBg')">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- STAFF MODAL -->
<div class="modal-bg" id="staffModalBg">
  <div class="modal">
    <h3 id="staffModalTitle">Add Staff Account</h3>
    <form id="staffForm">
      <input type="hidden" id="staffId">
      <div class="field"><label>Username</label><input type="text" id="staffUsername" required></div>
      <div class="field"><label>Password <span id="staffPassHint" style="font-weight:400;"></span></label><input type="text" id="staffPassword"></div>
      <div class="field"><label>Full Name</label><input type="text" id="staffFullname" required></div>
      <div class="field"><label>Role</label>
        <select id="staffRole">
          <option value="cashier">Cashier</option><option value="technician">Technician</option><option value="admin">Admin</option>
        </select>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('staffModalBg')">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

<svg style="display:none">
  <symbol id="icon-phone" viewBox="0 0 24 24"><rect x="6" y="2" width="12" height="20" rx="2"/><line x1="10" y1="18" x2="14" y2="18"/></symbol>
  <symbol id="icon-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></symbol>
  <symbol id="icon-display" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="18" x2="12" y2="21"/></symbol>
  <symbol id="icon-cover" viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="3"/><circle cx="12" cy="7" r="1.6"/></symbol>
  <symbol id="icon-plug" viewBox="0 0 24 24"><path d="M9 2v6M15 2v6M6 8h12l-1 6a5 5 0 0 1-10 0L6 8z"/><path d="M12 18v4"/></symbol>
  <symbol id="icon-exchange" viewBox="0 0 24 24"><path d="M7 10l-4 4 4 4"/><path d="M3 14h13a5 5 0 0 0 5-5"/><path d="M17 14l4-4-4-4"/><path d="M21 10H8a5 5 0 0 0-5 5"/></symbol>
  <symbol id="icon-menu" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></symbol>
  <symbol id="icon-plus" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></symbol>
  <symbol id="icon-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></symbol>
  <symbol id="icon-trash" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></symbol>
  <symbol id="icon-chart" viewBox="0 0 24 24"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></symbol>
  <symbol id="icon-wallet" viewBox="0 0 24 24"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h3v-4z"/></symbol>
  <symbol id="icon-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></symbol>
  <symbol id="icon-logout" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></symbol>
  <symbol id="icon-tool" viewBox="0 0 24 24"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L2 19l3 3 7.3-7.3a4 4 0 0 0 5.4-5.4l-3 3-3-3z"/></symbol>
  <symbol id="icon-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
  <symbol id="icon-truck" viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></symbol>
  <symbol id="icon-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></symbol>
  <symbol id="icon-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></symbol>
  <symbol id="icon-download" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></symbol>
  <symbol id="icon-refresh" viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></symbol>
  <symbol id="icon-alert" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></symbol>
</svg>

<script>
const API = 'api.php';
const ROLE = '<?php echo $role; ?>';
let currentTxnFilter = 'all';
let currentJobFilter = 'all';
let customersCache = [];

function showLoad(){ document.getElementById('loadbar').style.width='70%'; }
function hideLoad(){ const b=document.getElementById('loadbar'); b.style.width='100%'; setTimeout(()=>{b.style.width='0';},300); }

function toast(msg, icon='success'){
  Swal.fire({toast:true, position:'top-end', icon:icon, title:msg, showConfirmButton:false, timer:2200, timerProgressBar:true});
}
function confirmDelete(callback){
  Swal.fire({
    title:'Are you sure?', text:'This action cannot be undone.', icon:'warning',
    showCancelButton:true, confirmButtonColor:'#dc2626', cancelButtonColor:'#6b7280',
    confirmButtonText:'Yes, delete it'
  }).then(res=>{ if(res.isConfirmed) callback(); });
}
function checkAuth(d){
  if(d && d.message === 'Session expired. Please sign in again.'){ window.location.href='login.php'; return true; }
  if(d && d.message === 'You do not have permission for this action.'){ toast(d.message,'error'); return true; }
  return false;
}
function filterTable(bodyId, query){
  const rows = document.querySelectorAll(`#${bodyId} tr`);
  query = query.toLowerCase();
  rows.forEach(row=>{ row.style.display = row.innerText.toLowerCase().includes(query) ? '' : 'none'; });
}

/* ---------- NAVIGATION ---------- */
const titles = {dashboard:['Dashboard','Overview of your workshop'], lcd:['LCD Stock','Manage LCD inventory'], backcover:['Back Cover Stock','Manage back cover inventory'], accessories:['Accessories Stock','Manage accessories inventory'], jobs:['Service Jobs','Track repair jobs'], customers:['Customers','Manage customer records'], suppliers:['Suppliers','Manage supplier records'], transaction:['Purchase / Sale / Expense','Financial ledger'], reports:['Reports','Business insights'], staff:['Staff Accounts','Manage team access']};

document.querySelectorAll('.nav-item[data-tab]').forEach(item=>{
  item.addEventListener('click', ()=>{
    document.querySelectorAll('.nav-item').forEach(i=>i.classList.remove('active'));
    item.classList.add('active');
    const tab = item.dataset.tab;
    document.querySelectorAll('.tab-content').forEach(t=>t.classList.remove('active'));
    const target = document.getElementById('tab-'+tab);
    target.classList.add('active');
    document.getElementById('pageTitle').innerText = titles[tab][0];
    document.getElementById('pageSub').innerText = titles[tab][1];
    gsap.fromTo(target, {opacity:0, y:12}, {opacity:1, y:0, duration:.4, ease:'power2.out'});
    closeSidebar();
    loadTab(tab);
  });
});

function loadTab(tab){
  if(tab==='dashboard') loadDashboard();
  if(tab==='lcd') loadStock('lcd');
  if(tab==='backcover') loadStock('backcover');
  if(tab==='accessories') loadStock('accessories');
  if(tab==='jobs'){ loadCustomersForSelect(); loadJobs(); }
  if(tab==='customers') loadCustomers();
  if(tab==='suppliers') loadSuppliers();
  if(tab==='transaction') loadTransactions();
  if(tab==='staff') loadStaff();
}

const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
document.getElementById('menuBtn').addEventListener('click', ()=>{ sidebar.classList.add('open'); overlay.classList.add('show'); });
overlay.addEventListener('click', closeSidebar);
function closeSidebar(){ sidebar.classList.remove('open'); overlay.classList.remove('show'); }

/* ---------- DASHBOARD ---------- */
async function loadDashboard(){
  showLoad();
  const res = await fetch(`${API}?module=dashboard&action=summary`);
  const d = await res.json();
  hideLoad();
  if(checkAuth(d)) return;
  if(!d.success) return;

  const cards = [
    {icon:'icon-wallet', cls:'i-blue', label:'Total Purchase', value:'$ '+Number(d.totalPurchase).toLocaleString()},
    {icon:'icon-wallet', cls:'i-green', label:'Total Sale', value:'$ '+Number(d.totalSale).toLocaleString()},
    {icon:'icon-wallet', cls:'i-red', label:'Total Expense', value:'$ '+Number(d.totalExpense).toLocaleString()},
    {icon:'icon-chart', cls:'i-amber', label:'Net Profit', value:'$ '+Number(d.profit).toLocaleString()},
  ];
  const grid = document.getElementById('statsGrid');
  grid.innerHTML = cards.map(c=>`
    <div class="stat-card">
      <div class="info"><p>${c.label}</p><h3>${c.value}</h3></div>
      <div class="stat-icon ${c.cls}"><svg class="icon"><use href="#${c.icon}"/></svg></div>
    </div>`).join('');
  gsap.fromTo('.stat-card',{opacity:0,y:14},{opacity:1,y:0,duration:.45,stagger:.07,ease:'power2.out'});

  const statuses = ['received','diagnosing','repairing','ready','delivered'];
  const row = document.getElementById('jobStatusRow');
  row.innerHTML = statuses.map(s=>`<div class="job-pill"><span>${d.jobStats[s]||0}</span><small>${s}</small></div>`).join('');

  const lowList = document.getElementById('lowStockList');
  if(d.lowStock.length===0){
    lowList.innerHTML = `<div class="empty">All stock levels are healthy</div>`;
  } else {
    lowList.innerHTML = d.lowStock.map(item=>`
      <div class="low-stock-item">
        <span>${item.model} <small style="color:var(--gray);">(${item.category})</small></span>
        <span class="low-tag">${item.quantity} left</span>
      </div>`).join('');
  }

  loadChart();
}

let chartInstance;
async function loadChart(){
  const res = await fetch(`${API}?module=dashboard&action=chart`);
  const d = await res.json();
  if(checkAuth(d)) return;
  if(!d.success) return;

  const days = [];
  for(let i=6;i>=0;i--){ const dt = new Date(); dt.setDate(dt.getDate()-i); days.push(dt.toISOString().slice(0,10)); }
  const build = type => days.map(day=>{ const found = d.data.find(x=>x.txn_date===day && x.type===type); return found ? Number(found.total) : 0; });

  const ctx = document.getElementById('mainChart').getContext('2d');
  if(chartInstance) chartInstance.destroy();
  chartInstance = new Chart(ctx, {
    type:'bar',
    data:{ labels:days.map(d=>d.slice(5)), datasets:[
      {label:'Sale', data:build('sale'), backgroundColor:'#16a34a', borderRadius:6},
      {label:'Purchase', data:build('purchase'), backgroundColor:'#3b6ef5', borderRadius:6},
      {label:'Expense', data:build('expense'), backgroundColor:'#dc2626', borderRadius:6},
    ]},
    options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{position:'bottom', labels:{font:{family:'Poppins'}, boxWidth:10}}}, scales:{y:{beginAtZero:true, grid:{color:'#f0f3f9'}}, x:{grid:{display:false}}} }
  });
}

/* ---------- STOCK CRUD ---------- */
async function loadStock(module){
  showLoad();
  const res = await fetch(`${API}?module=${module}&action=list`);
  const d = await res.json();
  hideLoad();
  if(checkAuth(d)) return;
  const body = document.getElementById(module+'Body');
  if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="6" class="empty">No records found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td>${r.model}</td><td>${r.quantity}</td>
      <td>$ ${Number(r.purchase_price).toLocaleString()}</td><td>$ ${Number(r.sale_price).toLocaleString()}</td>
      <td>${r.reorder_level}</td>
      <td class="action-btns">
        <button class="icon-btn" onclick='editStock("${module}", ${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-edit"/></svg></button>
        <button class="icon-btn del" onclick="deleteStock('${module}', ${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>
      </td>
    </tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}

function openStockModal(module, data=null){
  document.getElementById('stockModule').value = module;
  document.getElementById('stockNameLabel').innerText = module==='accessories' ? 'Name' : 'Model';
  if(data){
    document.getElementById('stockModalTitle').innerText = 'Update Item';
    document.getElementById('stockId').value = data.id;
    document.getElementById('stockModel').value = data.model;
    document.getElementById('stockQty').value = data.quantity;
    document.getElementById('stockReorder').value = data.reorder_level;
    document.getElementById('stockPurchase').value = data.purchase_price;
    document.getElementById('stockSale').value = data.sale_price;
  } else {
    document.getElementById('stockModalTitle').innerText = 'Add New Item';
    document.getElementById('stockForm').reset();
    document.getElementById('stockId').value = '';
    document.getElementById('stockReorder').value = 5;
  }
  openModal('stockModalBg');
}
function editStock(module, data){ openStockModal(module, data); }

function deleteStock(module, id){
  confirmDelete(async ()=>{
    const fd = new FormData(); fd.append('id', id);
    const res = await fetch(`${API}?module=${module}&action=delete`, {method:'POST', body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadStock(module); } else { toast(d.message,'error'); }
  });
}

document.getElementById('stockForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const module = document.getElementById('stockModule').value;
  const id = document.getElementById('stockId').value;
  const fd = new FormData();
  fd.append('model', document.getElementById('stockModel').value);
  fd.append('quantity', document.getElementById('stockQty').value);
  fd.append('reorder_level', document.getElementById('stockReorder').value);
  fd.append('purchase_price', document.getElementById('stockPurchase').value);
  fd.append('sale_price', document.getElementById('stockSale').value);
  let url = `${API}?module=${module}&action=add`;
  if(id){ fd.append('id', id); url = `${API}?module=${module}&action=update`; }
  const res = await fetch(url, {method:'POST', body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('stockModalBg'); loadStock(module); } else { toast(d.message,'error'); }
});

/* ---------- CUSTOMERS ---------- */
async function loadCustomers(){
  showLoad();
  const res = await fetch(`${API}?module=customer&action=list`);
  const d = await res.json();
  hideLoad();
  if(checkAuth(d)) return;
  customersCache = d.data || [];
  const body = document.getElementById('customersBody');
  if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="5" class="empty">No customers found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td>${r.name}</td><td>${r.phone}</td><td>${r.email||'-'}</td><td>${r.address||'-'}</td>
      <td class="action-btns">
        <button class="icon-btn" onclick='editCustomer(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-edit"/></svg></button>
        ${ROLE==='admin'?`<button class="icon-btn del" onclick="deleteCustomer(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>`:''}
      </td>
    </tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}
async function loadCustomersForSelect(){
  if(customersCache.length===0){
    const res = await fetch(`${API}?module=customer&action=list`);
    const d = await res.json();
    if(d.success) customersCache = d.data;
  }
  const sel = document.getElementById('jobCustomer');
  sel.innerHTML = customersCache.map(c=>`<option value="${c.id}">${c.name} (${c.phone})</option>`).join('');
}
function openCustomerModal(data=null){
  if(data){
    document.getElementById('customerModalTitle').innerText = 'Update Customer';
    document.getElementById('customerId').value = data.id;
    document.getElementById('customerName').value = data.name;
    document.getElementById('customerPhone').value = data.phone;
    document.getElementById('customerEmail').value = data.email||'';
    document.getElementById('customerAddress').value = data.address||'';
  } else {
    document.getElementById('customerModalTitle').innerText = 'Add Customer';
    document.getElementById('customerForm').reset();
    document.getElementById('customerId').value = '';
  }
  openModal('customerModalBg');
}
function editCustomer(data){ openCustomerModal(data); }
function deleteCustomer(id){
  confirmDelete(async ()=>{
    const fd = new FormData(); fd.append('id', id);
    const res = await fetch(`${API}?module=customer&action=delete`, {method:'POST', body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); customersCache=[]; loadCustomers(); } else { toast(d.message,'error'); }
  });
}
document.getElementById('customerForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const id = document.getElementById('customerId').value;
  const fd = new FormData();
  fd.append('name', document.getElementById('customerName').value);
  fd.append('phone', document.getElementById('customerPhone').value);
  fd.append('email', document.getElementById('customerEmail').value);
  fd.append('address', document.getElementById('customerAddress').value);
  let url = `${API}?module=customer&action=add`;
  if(id){ fd.append('id', id); url = `${API}?module=customer&action=update`; }
  const res = await fetch(url, {method:'POST', body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('customerModalBg'); customersCache=[]; loadCustomers(); } else { toast(d.message,'error'); }
});

/* ---------- SUPPLIERS ---------- */
async function loadSuppliers(){
  showLoad();
  const res = await fetch(`${API}?module=supplier&action=list`);
  const d = await res.json();
  hideLoad();
  if(checkAuth(d)) return;
  const body = document.getElementById('suppliersBody');
  if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="6" class="empty">No suppliers found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td>${r.name}</td><td>${r.phone||'-'}</td><td>${r.email||'-'}</td><td>${r.address||'-'}</td>
      <td>$ ${Number(r.due_amount).toLocaleString()}</td>
      <td class="action-btns">
        <button class="icon-btn" onclick='editSupplier(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-edit"/></svg></button>
        <button class="icon-btn del" onclick="deleteSupplier(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>
      </td>
    </tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}
function openSupplierModal(data=null){
  if(data){
    document.getElementById('supplierModalTitle').innerText = 'Update Supplier';
    document.getElementById('supplierId').value = data.id;
    document.getElementById('supplierName').value = data.name;
    document.getElementById('supplierPhone').value = data.phone||'';
    document.getElementById('supplierEmail').value = data.email||'';
    document.getElementById('supplierAddress').value = data.address||'';
    document.getElementById('supplierDue').value = data.due_amount;
  } else {
    document.getElementById('supplierModalTitle').innerText = 'Add Supplier';
    document.getElementById('supplierForm').reset();
    document.getElementById('supplierId').value = '';
    document.getElementById('supplierDue').value = 0;
  }
  openModal('supplierModalBg');
}
function editSupplier(data){ openSupplierModal(data); }
function deleteSupplier(id){
  confirmDelete(async ()=>{
    const fd = new FormData(); fd.append('id', id);
    const res = await fetch(`${API}?module=supplier&action=delete`, {method:'POST', body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadSuppliers(); } else { toast(d.message,'error'); }
  });
}
document.getElementById('supplierForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const id = document.getElementById('supplierId').value;
  const fd = new FormData();
  fd.append('name', document.getElementById('supplierName').value);
  fd.append('phone', document.getElementById('supplierPhone').value);
  fd.append('email', document.getElementById('supplierEmail').value);
  fd.append('address', document.getElementById('supplierAddress').value);
  fd.append('due_amount', document.getElementById('supplierDue').value);
  let url = `${API}?module=supplier&action=add`;
  if(id){ fd.append('id', id); url = `${API}?module=supplier&action=update`; }
  const res = await fetch(url, {method:'POST', body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('supplierModalBg'); loadSuppliers(); } else { toast(d.message,'error'); }
});

/* ---------- SERVICE JOBS ---------- */
async function loadJobs(){
  showLoad();
  const res = await fetch(`${API}?module=job&action=list&status=${currentJobFilter}`);
  const d = await res.json();
  hideLoad();
  if(checkAuth(d)) return;
  const body = document.getElementById('jobsBody');
  if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="9" class="empty">No jobs found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td>${r.customer_name}<br><small style="color:var(--gray)">${r.customer_phone}</small></td>
      <td>${r.device_model}</td><td>${r.imei||'-'}</td>
      <td style="white-space:normal;max-width:180px;">${r.problem_description||'-'}</td>
      <td><span class="badge ${r.status}">${r.status}</span></td>
      <td>$ ${Number(r.estimated_cost).toLocaleString()}</td>
      <td>$ ${Number(r.final_cost).toLocaleString()}</td>
      <td>${r.technician||'-'}</td>
      <td class="action-btns">
        <button class="icon-btn" onclick='editJob(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-edit"/></svg></button>
        ${ROLE==='admin'?`<button class="icon-btn del" onclick="deleteJob(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>`:''}
      </td>
    </tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}
document.querySelectorAll('[data-jobfilter]').forEach(tab=>{
  tab.addEventListener('click', ()=>{
    document.querySelectorAll('[data-jobfilter]').forEach(t=>t.classList.remove('active'));
    tab.classList.add('active');
    currentJobFilter = tab.dataset.jobfilter;
    loadJobs();
  });
});
async function openJobModal(data=null){
  await loadCustomersForSelect();
  if(data){
    document.getElementById('jobModalTitle').innerText = 'Update Service Job';
    document.getElementById('jobId').value = data.id;
    document.getElementById('jobCustomer').value = data.customer_id;
    document.getElementById('jobCustomer').disabled = true;
    document.getElementById('jobDevice').value = data.device_model;
    document.getElementById('jobImei').value = data.imei||'';
    document.getElementById('jobProblem').value = data.problem_description||'';
    document.getElementById('jobParts').value = data.parts_used||'';
    document.getElementById('jobEstimate').value = data.estimated_cost;
    document.getElementById('jobFinal').value = data.final_cost;
    document.getElementById('jobStatus').value = data.status;
    document.getElementById('jobWarranty').value = data.warranty_days;
    document.getElementById('jobTechnician').value = data.technician||'';
    document.getElementById('jobPartsField').style.display='block';
    document.getElementById('jobFinalField').style.display='block';
    document.getElementById('jobStatusField').style.display='block';
    document.getElementById('jobWarrantyField').style.display='block';
  } else {
    document.getElementById('jobModalTitle').innerText = 'New Service Job';
    document.getElementById('jobForm').reset();
    document.getElementById('jobId').value = '';
    document.getElementById('jobCustomer').disabled = false;
    document.getElementById('jobPartsField').style.display='none';
    document.getElementById('jobFinalField').style.display='none';
    document.getElementById('jobStatusField').style.display='none';
    document.getElementById('jobWarrantyField').style.display='none';
  }
  openModal('jobModalBg');
}
function editJob(data){ openJobModal(data); }
function deleteJob(id){
  confirmDelete(async ()=>{
    const fd = new FormData(); fd.append('id', id);
    const res = await fetch(`${API}?module=job&action=delete`, {method:'POST', body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadJobs(); } else { toast(d.message,'error'); }
  });
}
document.getElementById('jobForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const id = document.getElementById('jobId').value;
  const fd = new FormData();
  fd.append('device_model', document.getElementById('jobDevice').value);
  fd.append('imei', document.getElementById('jobImei').value);
  fd.append('problem_description', document.getElementById('jobProblem').value);
  fd.append('estimated_cost', document.getElementById('jobEstimate').value);
  fd.append('technician', document.getElementById('jobTechnician').value);
  let url;
  if(id){
    fd.append('id', id);
    fd.append('parts_used', document.getElementById('jobParts').value);
    fd.append('final_cost', document.getElementById('jobFinal').value || 0);
    fd.append('status', document.getElementById('jobStatus').value);
    fd.append('warranty_days', document.getElementById('jobWarranty').value || 0);
    url = `${API}?module=job&action=update`;
  } else {
    fd.append('customer_id', document.getElementById('jobCustomer').value);
    url = `${API}?module=job&action=add`;
  }
  const res = await fetch(url, {method:'POST', body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('jobModalBg'); loadJobs(); if(document.getElementById('tab-dashboard').classList.contains('active')) loadDashboard(); } else { toast(d.message,'error'); }
});

/* ---------- TRANSACTIONS ---------- */
async function loadTransactions(){
  showLoad();
  const res = await fetch(`${API}?module=transaction&action=list&type=${currentTxnFilter}`);
  const d = await res.json();
  hideLoad();
  if(checkAuth(d)) return;
  const body = document.getElementById('txnBody');
  if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="7" class="empty">No entries found</td></tr>`; return; }
  const typeLabel = {sale:'Sale', purchase:'Purchase', expense:'Expense'};
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td>${r.txn_date}</td><td><span class="badge ${r.type}">${typeLabel[r.type]}</span></td>
      <td>${r.item_name}</td><td>${r.quantity}</td><td>$ ${Number(r.amount).toLocaleString()}</td><td>${r.note||'-'}</td>
      <td class="action-btns">
        ${ROLE==='admin'?`<button class="icon-btn del" onclick="deleteTxn(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>`:''}
      </td>
    </tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}
document.querySelectorAll('[data-filter]').forEach(tab=>{
  tab.addEventListener('click', ()=>{
    document.querySelectorAll('[data-filter]').forEach(t=>t.classList.remove('active'));
    tab.classList.add('active');
    currentTxnFilter = tab.dataset.filter;
    loadTransactions();
  });
});
function openTxnModal(){
  document.getElementById('txnForm').reset();
  document.getElementById('txnDate').value = new Date().toISOString().slice(0,10);
  openModal('txnModalBg');
}
function deleteTxn(id){
  confirmDelete(async ()=>{
    const fd = new FormData(); fd.append('id', id);
    const res = await fetch(`${API}?module=transaction&action=delete`, {method:'POST', body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadTransactions(); } else { toast(d.message,'error'); }
  });
}
document.getElementById('txnForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const fd = new FormData();
  fd.append('type', document.getElementById('txnType').value);
  fd.append('item_source', document.getElementById('txnSource').value);
  fd.append('item_name', document.getElementById('txnName').value);
  fd.append('quantity', document.getElementById('txnQty').value);
  fd.append('amount', document.getElementById('txnAmount').value);
  fd.append('txn_date', document.getElementById('txnDate').value);
  fd.append('note', document.getElementById('txnNote').value);
  const res = await fetch(`${API}?module=transaction&action=add`, {method:'POST', body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('txnModalBg'); loadTransactions(); if(document.getElementById('tab-dashboard').classList.contains('active')) loadDashboard(); } else { toast(d.message,'error'); }
});

/* ---------- REPORTS ---------- */
async function loadTopSelling(){
  const from = document.getElementById('reportFrom').value;
  const to = document.getElementById('reportTo').value;
  showLoad();
  const res = await fetch(`${API}?module=reports&action=topselling&from=${from}&to=${to}`);
  const d = await res.json();
  hideLoad();
  if(checkAuth(d)) return;
  const body = document.getElementById('reportBody');
  if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="3" class="empty">No sales data found for this period</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`<tr><td>${r.item_name}</td><td>${r.qty}</td><td>$ ${Number(r.total).toLocaleString()}</td></tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}
async function exportCSV(module){
  const res = await fetch(`${API}?module=${module}&action=list&type=all`);
  const d = await res.json();
  if(!d.success || d.data.length===0){ toast('No data to export','error'); return; }
  const headers = Object.keys(d.data[0]);
  let csv = headers.join(',') + '\n';
  d.data.forEach(row=>{ csv += headers.map(h=>`"${(row[h]??'').toString().replace(/"/g,'""')}"`).join(',') + '\n'; });
  const blob = new Blob([csv], {type:'text/csv'});
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url; a.download = `${module}_export_${new Date().toISOString().slice(0,10)}.csv`;
  a.click(); URL.revokeObjectURL(url);
  toast('CSV file downloaded');
}

/* ---------- STAFF ---------- */
async function loadStaff(){
  showLoad();
  const res = await fetch(`${API}?module=user&action=list`);
  const d = await res.json();
  hideLoad();
  if(checkAuth(d)) return;
  const body = document.getElementById('staffBody');
  if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="4" class="empty">No staff accounts found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td>${r.username}</td><td>${r.full_name}</td><td><span class="badge ${r.role}">${r.role}</span></td>
      <td class="action-btns">
        <button class="icon-btn" onclick='editStaff(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-edit"/></svg></button>
        <button class="icon-btn del" onclick="deleteStaff(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>
      </td>
    </tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}
function openStaffModal(data=null){
  if(data){
    document.getElementById('staffModalTitle').innerText = 'Update Staff Account';
    document.getElementById('staffId').value = data.id;
    document.getElementById('staffUsername').value = data.username;
    document.getElementById('staffUsername').disabled = true;
    document.getElementById('staffFullname').value = data.full_name;
    document.getElementById('staffRole').value = data.role;
    document.getElementById('staffPassword').value = '';
    document.getElementById('staffPassHint').innerText = '(leave blank to keep unchanged)';
  } else {
    document.getElementById('staffModalTitle').innerText = 'Add Staff Account';
    document.getElementById('staffForm').reset();
    document.getElementById('staffId').value = '';
    document.getElementById('staffUsername').disabled = false;
    document.getElementById('staffPassHint').innerText = '';
  }
  openModal('staffModalBg');
}
function editStaff(data){ openStaffModal(data); }
function deleteStaff(id){
  confirmDelete(async ()=>{
    const fd = new FormData(); fd.append('id', id);
    const res = await fetch(`${API}?module=user&action=delete`, {method:'POST', body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadStaff(); } else { toast(d.message,'error'); }
  });
}
document.getElementById('staffForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const id = document.getElementById('staffId').value;
  const fd = new FormData();
  fd.append('username', document.getElementById('staffUsername').value);
  fd.append('password', document.getElementById('staffPassword').value);
  fd.append('full_name', document.getElementById('staffFullname').value);
  fd.append('role', document.getElementById('staffRole').value);
  let url = `${API}?module=user&action=add`;
  if(id){ fd.append('id', id); url = `${API}?module=user&action=update`; }
  const res = await fetch(url, {method:'POST', body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('staffModalBg'); loadStaff(); } else { toast(d.message,'error'); }
});

/* ---------- MODAL HELPERS ---------- */
function openModal(id){
  const bg = document.getElementById(id);
  bg.style.display='flex';
  gsap.fromTo(bg.querySelector('.modal'),{opacity:0,y:16,scale:.97},{opacity:1,y:0,scale:1,duration:.3,ease:'power2.out'});
}
function closeModal(id){
  const bg = document.getElementById(id);
  gsap.to(bg.querySelector('.modal'),{opacity:0,y:16,scale:.97,duration:.2,onComplete:()=>bg.style.display='none'});
}

/* ---------- INIT ---------- */
loadDashboard();
</script>
</body>
</html>