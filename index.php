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
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title>Mobile Service POS</title>
<link rel="icon" type="image/png" href="assets/fevicon.png">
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
html,body{width:100%;overflow-x:hidden;}
body{background:var(--bg);color:var(--ink);}
.icon{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0;}

#pageLoader{
  position:fixed;inset:0;background:rgba(250,251,253,.94);z-index:99999;
  display:flex;align-items:center;justify-content:center;flex-direction:column;gap:14px;
  transition:opacity .3s ease, visibility .3s ease;
}
#pageLoader img{width:72px;height:72px;object-fit:contain;}
#pageLoader.hide{opacity:0;visibility:hidden;pointer-events:none;}
#pageLoader span{font-size:12.5px;color:var(--gray);font-weight:500;letter-spacing:.3px;}

.app{display:flex;min-height:100vh;width:100%;}
.sidebar{
  width:250px;background:#fff;border-right:1px solid var(--border);padding:20px 14px;
  position:fixed;height:100vh;top:0;left:0;display:flex;flex-direction:column;gap:3px;
  transition:transform .3s ease;z-index:100;overflow-y:auto;
}
.brand{display:flex;align-items:center;gap:10px;padding:6px 10px 20px;font-weight:600;font-size:15.5px;}
.brand-icon{width:36px;height:36px;border-radius:10px;background:var(--blue-light);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0;}
.brand-icon img{width:100%;height:100%;object-fit:contain;padding:5px;}
.nav-group-label{font-size:10.5px;color:#a3acbb;text-transform:uppercase;letter-spacing:.5px;padding:13px 12px 6px;font-weight:600;}
.nav-item{
  display:flex;align-items:center;gap:11px;padding:10px 12px;border-radius:10px;
  color:#4b5563;text-decoration:none;cursor:pointer;font-size:13.5px;transition:.2s;font-weight:500;
}
.nav-item:hover{background:var(--blue-light);color:var(--blue);}
.nav-item.active{background:var(--blue);color:#fff;}
.sidebar-footer{margin-top:auto;padding-top:14px;border-top:1px solid var(--border);}
.user-box{display:flex;align-items:center;gap:10px;font-size:13px;padding:8px 10px;}
.avatar{width:34px;height:34px;border-radius:10px;background:var(--blue);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:600;font-size:13px;flex-shrink:0;}
.user-meta{overflow:hidden;}
.user-meta div{white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.user-meta small{color:var(--gray);font-size:11px;text-transform:capitalize;}
.logout-link{display:flex;align-items:center;gap:10px;padding:9px 12px;color:var(--red);text-decoration:none;font-size:13px;margin-top:4px;border-radius:10px;transition:.2s;font-weight:500;}
.logout-link:hover{background:var(--red-light);}

.main{margin-left:250px;flex:1;padding:24px 28px;transition:.3s;min-width:0;width:calc(100% - 250px);}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px;gap:10px;flex-wrap:wrap;}
.topbar h1{font-size:19px;font-weight:600;line-height:1.2;}
.topbar .sub{color:var(--gray);font-size:12.5px;margin-top:2px;}
.menu-btn{display:none;background:#fff;border:1px solid var(--border);border-radius:10px;padding:8px;cursor:pointer;flex-shrink:0;}
.overlay{display:none;position:fixed;inset:0;background:rgba(26,31,43,.35);z-index:90;}
.icon-btn-top{width:38px;height:38px;border-radius:10px;border:1px solid var(--border);background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--gray);transition:.2s;flex-shrink:0;}
.icon-btn-top:hover{background:var(--blue-light);color:var(--blue);border-color:var(--blue-soft);}

.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;}
.stat-card{background:var(--card);border-radius:var(--radius);padding:18px;box-shadow:0 1px 3px rgba(26,31,43,.04);display:flex;justify-content:space-between;align-items:flex-start;border:1px solid var(--border);min-width:0;}
.stat-card .info{min-width:0;}
.stat-card .info p{color:var(--gray);font-size:12px;margin-bottom:6px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.stat-card .info h3{font-size:19px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.stat-icon{width:40px;height:40px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-left:8px;}
.i-blue{background:var(--blue-light);color:var(--blue);}
.i-green{background:var(--green-light);color:var(--green);}
.i-red{background:var(--red-light);color:var(--red);}
.i-amber{background:var(--amber-light);color:var(--amber);}

.panel{background:var(--card);border-radius:var(--radius);padding:20px;box-shadow:0 1px 3px rgba(26,31,43,.04);border:1px solid var(--border);margin-bottom:18px;min-width:0;}
.panel h2{font-size:15px;font-weight:600;margin-bottom:15px;display:flex;align-items:center;gap:9px;}
.two-col{display:grid;grid-template-columns:1.6fr 1fr;gap:16px;}
.chart-wrap{height:260px;position:relative;}
.chart-wrap.tall{height:300px;}

.job-status-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(75px,1fr));gap:8px;}
.job-pill{background:var(--bg);border:1px solid var(--border);border-radius:12px;padding:10px 6px;text-align:center;}
.job-pill span{display:block;font-size:18px;font-weight:600;margin-bottom:2px;}
.job-pill small{color:var(--gray);font-size:10px;text-transform:capitalize;}

.low-stock-item{display:flex;justify-content:space-between;align-items:center;gap:8px;padding:10px 0;border-bottom:1px solid var(--border);font-size:12.5px;}
.low-stock-item:last-child{border:none;}
.low-stock-item span:first-child{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
.low-tag{background:var(--red-light);color:var(--red);padding:3px 8px;border-radius:6px;font-size:11px;font-weight:600;flex-shrink:0;}

.section-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;gap:10px;flex-wrap:wrap;}
.section-head h2{flex:1 1 100%;}
.search-box{position:relative;flex:1;min-width:150px;}
.search-box .icon{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--gray);width:16px;height:16px;}
.search-box input{width:100%;padding:9px 12px 9px 36px;border:1.5px solid var(--border);border-radius:10px;font-size:13px;outline:none;background:var(--bg);transition:.2s;}
.search-box input:focus{border-color:var(--blue);background:#fff;}

.btn{display:flex;align-items:center;gap:7px;background:var(--blue);color:#fff;border:none;padding:10px 16px;border-radius:10px;cursor:pointer;font-size:13px;font-weight:600;transition:.2s;white-space:nowrap;justify-content:center;}
.btn:hover{background:var(--blue-dark);transform:translateY(-1px);}
.btn:active{transform:translateY(0);}
.btn.outline{background:#fff;color:var(--gray);border:1.5px solid var(--border);}
.btn.outline:hover{border-color:var(--blue);color:var(--blue);background:var(--blue-light);}
.btn.danger{background:var(--red);}
.btn.danger:hover{background:#c31818;}
.btn.small{padding:7px 12px;font-size:12px;}

.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:10px;}
table{width:100%;border-collapse:collapse;font-size:13px;min-width:600px;}
thead th{text-align:left;color:var(--gray);font-weight:600;padding:10px 12px;border-bottom:1.5px solid var(--border);white-space:nowrap;font-size:11.5px;text-transform:uppercase;letter-spacing:.3px;}
tbody td{padding:11px 12px;border-bottom:1px solid var(--border);white-space:nowrap;}
tbody tr{transition:.15s;}
tbody tr:hover{background:var(--bg);}
.badge{padding:4px 10px;border-radius:8px;font-size:11px;font-weight:600;white-space:nowrap;text-transform:capitalize;}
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
.badge.smartphone{background:var(--blue-light);color:var(--blue);}
.badge.button{background:var(--amber-light);color:var(--amber);}
.badge.display{background:var(--purple-light);color:var(--purple);}
.badge.battery{background:var(--green-light);color:var(--green);}
.badge.speaker{background:var(--blue-light);color:var(--blue);}
.badge.charging_port{background:var(--amber-light);color:var(--amber);}
.badge.camera{background:#fde8f0;color:#db2777;}
.badge.other{background:#f1f5f9;color:#475569;}
.action-btns{display:flex;gap:6px;}
.icon-btn{width:32px;height:32px;border-radius:9px;border:1px solid var(--border);background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--gray);transition:.2s;flex-shrink:0;}
.icon-btn:hover{background:var(--blue-light);color:var(--blue);}
.icon-btn.del:hover{color:var(--red);background:var(--red-light);}
.icon-btn.print:hover{color:var(--green);background:var(--green-light);}

.filter-tabs{display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;overflow-x:auto;padding-bottom:2px;}
.filter-tab{padding:8px 14px;border-radius:9px;border:1.5px solid var(--border);background:#fff;cursor:pointer;font-size:12px;color:var(--gray);font-weight:500;transition:.2s;white-space:nowrap;flex-shrink:0;}
.filter-tab.active{background:var(--blue);color:#fff;border-color:var(--blue);}

.modal-bg{display:none;position:fixed;inset:0;background:rgba(26,31,43,.45);z-index:200;align-items:center;justify-content:center;padding:16px;}
.modal{background:#fff;border-radius:20px;padding:24px;width:100%;max-width:440px;max-height:88vh;overflow-y:auto;}
.modal.wide{max-width:520px;}
.modal h3{margin-bottom:16px;font-size:16px;font-weight:600;}
.field{margin-bottom:14px;}
.field label{display:block;font-size:12px;color:var(--gray);margin-bottom:6px;font-weight:500;}
.field input,.field select,.field textarea{width:100%;padding:10px 12px;border:1.5px solid var(--border);border-radius:10px;font-size:13.5px;outline:none;transition:.2s;background:var(--bg);}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--blue);background:#fff;box-shadow:0 0 0 4px var(--blue-light);}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.modal-actions{display:flex;gap:10px;margin-top:18px;}
.modal-actions .btn{flex:1;justify-content:center;}

.empty{text-align:center;padding:36px 10px;color:var(--gray);font-size:13px;}
.tab-content{display:none;}
.tab-content.active{display:block;}

.settings-tabs{display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;border-bottom:1px solid var(--border);padding-bottom:0;overflow-x:auto;}
.settings-tab{padding:10px 16px;border:none;background:transparent;cursor:pointer;font-size:13px;font-weight:600;color:var(--gray);border-bottom:2px solid transparent;transition:.2s;display:flex;align-items:center;gap:7px;white-space:nowrap;}
.settings-tab.active{color:var(--blue);border-bottom-color:var(--blue);}
.settings-panel{display:none;}
.settings-panel.active{display:block;}
.dev-info-card{display:flex;gap:16px;align-items:flex-start;flex-wrap:wrap;}
.dev-info-item{background:var(--bg);border:1px solid var(--border);border-radius:12px;padding:16px;flex:1;min-width:180px;}
.dev-info-item h4{font-size:12px;color:var(--gray);font-weight:500;margin-bottom:6px;text-transform:uppercase;letter-spacing:.3px;}
.dev-info-item p{font-size:14px;font-weight:600;}

.print-choice{display:flex;gap:12px;margin-top:6px;}
.print-choice-btn{flex:1;border:1.5px solid var(--border);border-radius:12px;padding:16px 10px;text-align:center;cursor:pointer;background:var(--bg);transition:.2s;}
.print-choice-btn:hover{border-color:var(--blue);background:var(--blue-light);}
.print-choice-btn svg{width:26px;height:26px;margin-bottom:6px;color:var(--blue);}
.print-choice-btn p{font-size:12.5px;font-weight:600;}

@media(max-width:1024px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;width:100%;padding:20px;}
  .menu-btn{display:flex;}
  .overlay.show{display:block;}
  .grid{grid-template-columns:repeat(2,1fr);}
  .two-col{grid-template-columns:1fr;}
}
@media(max-width:640px){
  .main{padding:16px;}
  .grid{grid-template-columns:1fr 1fr;gap:10px;}
  .stat-card{padding:14px;flex-direction:column;align-items:flex-start;gap:10px;}
  .stat-icon{margin-left:0;order:-1;}
  .topbar h1{font-size:17px;}
  .topbar .sub{display:none;}
  .panel{padding:16px;border-radius:14px;}
  .section-head{gap:8px;}
  .search-box{min-width:100%;order:3;}
  .btn{padding:9px 13px;font-size:12.5px;}
  .field-row{grid-template-columns:1fr;}
  .modal{padding:20px;border-radius:16px;}
  .job-status-row{grid-template-columns:repeat(3,1fr);}
  table{font-size:12px;min-width:520px;}
  thead th{padding:8px 10px;font-size:10.5px;}
  tbody td{padding:9px 10px;}
  .settings-tab{padding:9px 12px;font-size:12px;}
  .print-choice{flex-direction:column;}
}
@media(max-width:380px){
  .grid{grid-template-columns:1fr;}
  .job-status-row{grid-template-columns:repeat(2,1fr);}
}

/* PRINT STYLES */
@media print{
  body *{visibility:hidden;}
  #invoicePrintArea, #invoicePrintArea *{visibility:visible;}
  #invoicePrintArea{position:absolute;top:0;left:0;width:100%;}
}
</style>
</head>
<body>

<div id="pageLoader"><img src="assets/loading.gif" alt="Loading"><span>Loading, please wait...</span></div>

<div class="app">
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <div class="brand-icon"><img src="assets/logo.png" alt="Logo"></div>
      <span id="sidebarShopName">Mobile Service POS</span>
    </div>

    <div class="nav-item active" data-tab="dashboard"><svg class="icon"><use href="#icon-grid"/></svg> Dashboard</div>

    <div class="nav-group-label">Repair Jobs</div>
    <div class="nav-item" data-tab="jobs"><svg class="icon"><use href="#icon-tool"/></svg> Service Jobs</div>
    <div class="nav-item" data-tab="customers"><svg class="icon"><use href="#icon-users"/></svg> Customers</div>

    <div class="nav-group-label">Inventory</div>
    <div class="nav-item" data-tab="accessories"><svg class="icon"><use href="#icon-plug"/></svg> Accessories Stock</div>
    <div class="nav-item" data-tab="parts"><svg class="icon"><use href="#icon-display"/></svg> Mobile Parts Stock</div>
    <div class="nav-item" data-tab="mobile"><svg class="icon"><use href="#icon-phone"/></svg> Mobile Stock</div>
    <?php if($role==='admin'): ?>
    <div class="nav-item" data-tab="suppliers"><svg class="icon"><use href="#icon-truck"/></svg> Suppliers</div>
    <?php endif; ?>

    <div class="nav-group-label">Finance</div>
    <div class="nav-item" data-tab="purchase"><svg class="icon"><use href="#icon-download"/></svg> Purchase</div>
    <div class="nav-item" data-tab="sale"><svg class="icon"><use href="#icon-wallet"/></svg> Sale</div>
    <div class="nav-item" data-tab="expense"><svg class="icon"><use href="#icon-exchange"/></svg> Expense</div>
    <?php if($role==='admin'): ?>
    <div class="nav-item" data-tab="reports"><svg class="icon"><use href="#icon-chart"/></svg> Reports</div>
    <?php endif; ?>

    <?php if($role==='admin'): ?>
    <div class="nav-group-label">Administration</div>
    <div class="nav-item" data-tab="settings"><svg class="icon"><use href="#icon-shield"/></svg> Settings</div>
    <?php endif; ?>

    <div class="sidebar-footer">
      <div class="user-box">
        <div class="avatar"><?php echo strtoupper(substr($fullName,0,1)); ?></div>
        <div class="user-meta"><div><?php echo $fullName; ?></div><small><?php echo htmlspecialchars($role); ?></small></div>
      </div>
      <a href="logout.php" class="logout-link"><svg class="icon" style="width:15px;height:15px"><use href="#icon-logout"/></svg> Sign Out</a>
    </div>
  </aside>
  <div class="overlay" id="overlay"></div>

  <main class="main">
    <div class="topbar">
      <div style="display:flex;align-items:center;gap:12px;min-width:0;">
        <button class="menu-btn" id="menuBtn"><svg class="icon"><use href="#icon-menu"/></svg></button>
        <div style="min-width:0;"><h1 id="pageTitle">Dashboard</h1><div class="sub" id="pageSub">Overview of your workshop</div></div>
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
          <h2 style="margin-top:18px;"><svg class="icon"><use href="#icon-alert"/></svg> Low Stock Alerts</h2>
          <div id="lowStockList"></div>
        </div>
      </div>
      <div class="panel">
        <h2><svg class="icon"><use href="#icon-users"/></svg> Sales by Staff</h2>
        <div class="chart-wrap tall"><canvas id="staffChart"></canvas></div>
      </div>
    </section>

    <!-- ACCESSORIES -->
    <section class="tab-content" id="tab-accessories">
      <div class="panel">
        <div class="section-head">
          <h2 style="margin:0;"><svg class="icon"><use href="#icon-plug"/></svg> Accessories Stock</h2>
          <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search accessory..." oninput="filterTable('accessoriesBody', this.value)"></div>
          <button class="btn" onclick="openAccessoryModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Item</button>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Item Name</th><th>Quantity</th><th>Purchase Price</th><th>Sale Price</th><th>Reorder Level</th><th>Action</th></tr></thead>
          <tbody id="accessoriesBody"></tbody>
        </table></div>
      </div>
    </section>

    <!-- MOBILE PARTS -->
    <section class="tab-content" id="tab-parts">
      <div class="panel">
        <div class="section-head">
          <h2 style="margin:0;"><svg class="icon"><use href="#icon-display"/></svg> Mobile Parts Stock</h2>
          <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search part..." oninput="filterTable('partsBody', this.value)"></div>
          <button class="btn" onclick="openPartModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Part</button>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Category</th><th>Model / Fits Device</th><th>Quantity</th><th>Purchase Price</th><th>Sale Price</th><th>Reorder Level</th><th>Action</th></tr></thead>
          <tbody id="partsBody"></tbody>
        </table></div>
      </div>
    </section>

    <!-- MOBILE STOCK -->
    <section class="tab-content" id="tab-mobile">
      <div class="panel">
        <div class="section-head">
          <h2 style="margin:0;"><svg class="icon"><use href="#icon-phone"/></svg> Mobile Stock</h2>
          <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search brand or model..." oninput="filterTable('mobileBody', this.value)"></div>
          <button class="btn" onclick="openMobileModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Mobile</button>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Type</th><th>Brand</th><th>Model</th><th>IMEI</th><th>Quantity</th><th>Purchase Price</th><th>Sale Price</th><th>Action</th></tr></thead>
          <tbody id="mobileBody"></tbody>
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

    <!-- PURCHASE -->
    <section class="tab-content" id="tab-purchase">
      <div class="panel">
        <div class="section-head">
          <h2 style="margin:0;"><svg class="icon"><use href="#icon-download"/></svg> Purchase Ledger</h2>
          <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search item..." oninput="filterTable('purchaseBody', this.value)"></div>
          <button class="btn" onclick="openTxnModal('purchase')"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> New Purchase</button>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Date</th><th>Item</th><th>Category</th><th>Qty</th><th>Amount</th><th>Note</th><th>Action</th></tr></thead>
          <tbody id="purchaseBody"></tbody>
        </table></div>
      </div>
    </section>

    <!-- SALE -->
    <section class="tab-content" id="tab-sale">
      <div class="panel">
        <div class="section-head">
          <h2 style="margin:0;"><svg class="icon"><use href="#icon-wallet"/></svg> Sale Ledger</h2>
          <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search item or customer..." oninput="filterTable('saleBody', this.value)"></div>
          <button class="btn" onclick="openTxnModal('sale')"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> New Sale</button>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Date</th><th>Item</th><th>Customer</th><th>Qty</th><th>Amount</th><th>Sold By</th><th>Action</th></tr></thead>
          <tbody id="saleBody"></tbody>
        </table></div>
      </div>
    </section>

    <!-- EXPENSE -->
    <section class="tab-content" id="tab-expense">
      <div class="panel">
        <div class="section-head">
          <h2 style="margin:0;"><svg class="icon"><use href="#icon-exchange"/></svg> Expense Ledger</h2>
          <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search expense..." oninput="filterTable('expenseBody', this.value)"></div>
          <button class="btn" onclick="openTxnModal('expense')"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> New Expense</button>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Date</th><th>Description</th><th>Amount</th><th>Note</th><th>Action</th></tr></thead>
          <tbody id="expenseBody"></tbody>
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
        <button class="btn outline" onclick="exportCSV()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-download"/></svg> Export Transactions (CSV)</button>
      </div>
    </section>

    <!-- SETTINGS -->
    <section class="tab-content" id="tab-settings">
      <div class="panel">
        <div class="settings-tabs">
          <button class="settings-tab active" data-settingstab="shop"><svg class="icon" style="width:16px;height:16px"><use href="#icon-shop"/></svg> Shop Settings</button>
          <button class="settings-tab" data-settingstab="staff"><svg class="icon" style="width:16px;height:16px"><use href="#icon-shield"/></svg> Staff Accounts</button>
          <button class="settings-tab" data-settingstab="backup"><svg class="icon" style="width:16px;height:16px"><use href="#icon-download"/></svg> Backup Database</button>
          <button class="settings-tab" data-settingstab="developer"><svg class="icon" style="width:16px;height:16px"><use href="#icon-info"/></svg> Developer Info</button>
        </div>

        <div class="settings-panel active" id="settings-shop">
          <h2 style="margin-bottom:16px;">Shop Settings</h2>
          <form id="shopSettingsForm">
            <div class="field"><label>Shop Name (shown on invoices)</label><input type="text" id="settingShopName" required></div>
            <div class="field-row">
              <div class="field"><label>Shop Phone</label><input type="text" id="settingShopPhone"></div>
              <div class="field"><label>Currency Symbol</label><input type="text" id="settingCurrency" maxlength="5" required></div>
            </div>
            <div class="field"><label>Shop Address</label><textarea id="settingShopAddress" rows="2"></textarea></div>
            <div class="field"><label>Default Print Type</label>
              <select id="settingPrintType">
                <option value="a4">A4 Printer</option>
                <option value="thermal">Thermal Printer</option>
              </select>
            </div>
            <button type="submit" class="btn"><svg class="icon" style="width:14px;height:14px"><use href="#icon-check"/></svg> Save Settings</button>
          </form>
        </div>

        <div class="settings-panel" id="settings-staff">
          <div class="section-head">
            <h2 style="margin:0;">Staff Accounts</h2>
            <button class="btn" onclick="openStaffModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Staff</button>
          </div>
          <div class="table-wrap"><table>
            <thead><tr><th>Username</th><th>Full Name</th><th>Role</th><th>Action</th></tr></thead>
            <tbody id="staffBody"></tbody>
          </table></div>
        </div>

        <div class="settings-panel" id="settings-backup">
          <h2 style="margin-bottom:10px;">Backup Database</h2>
          <p style="color:var(--gray);font-size:13px;margin-bottom:16px;">Download a full SQL backup of all your data. Keep this file safe in case you need to restore your data later.</p>
          <button class="btn" onclick="window.open('backup.php','_blank')"><svg class="icon" style="width:14px;height:14px"><use href="#icon-download"/></svg> Download Backup Now</button>
        </div>

        <div class="settings-panel" id="settings-developer">
          <h2 style="margin-bottom:16px;">Developer Information</h2>
          <div class="dev-info-card">
            <div class="dev-info-item"><h4>Application</h4><p>Mobile Service POS</p></div>
            <div class="dev-info-item"><h4>Version</h4><p>1.1.0</p></div>
            <div class="dev-info-item"><h4>Built With</h4><p>PHP, MySQL, JavaScript</p></div>
            <div class="dev-info-item"><h4>Support Contact</h4><p>Update this section with your contact info</p></div>
          </div>
        </div>
      </div>
    </section>
    <?php endif; ?>
  </main>
</div>

<!-- ACCESSORY MODAL -->
<div class="modal-bg" id="accessoryModalBg">
  <div class="modal">
    <h3 id="accessoryModalTitle">Add Accessory</h3>
    <form id="accessoryForm">
      <input type="hidden" id="accessoryId">
      <div class="field"><label>Item Name</label><input type="text" id="accessoryModel" placeholder="e.g. Charger, Headphone, Battery" required></div>
      <div class="field-row">
        <div class="field"><label>Quantity</label><input type="number" id="accessoryQty" required></div>
        <div class="field"><label>Reorder Level</label><input type="number" id="accessoryReorder" value="5" required></div>
      </div>
      <div class="field-row">
        <div class="field"><label>Purchase Price</label><input type="number" step="0.01" id="accessoryPurchase" required></div>
        <div class="field"><label>Sale Price</label><input type="number" step="0.01" id="accessorySale" required></div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('accessoryModalBg')">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- MOBILE PART MODAL -->
<div class="modal-bg" id="partModalBg">
  <div class="modal">
    <h3 id="partModalTitle">Add Mobile Part</h3>
    <form id="partForm">
      <input type="hidden" id="partId">
      <div class="field"><label>Category</label>
        <select id="partCategory">
          <option value="display">Display</option>
          <option value="battery">Battery</option>
          <option value="speaker">Speaker</option>
          <option value="charging_port">Charging Port</option>
          <option value="camera">Camera</option>
          <option value="other">Other</option>
        </select>
      </div>
      <div class="field"><label>Model / Fits Device</label><input type="text" id="partModel" placeholder="e.g. iPhone 11 Display" required></div>
      <div class="field-row">
        <div class="field"><label>Quantity</label><input type="number" id="partQty" required></div>
        <div class="field"><label>Reorder Level</label><input type="number" id="partReorder" value="5" required></div>
      </div>
      <div class="field-row">
        <div class="field"><label>Purchase Price</label><input type="number" step="0.01" id="partPurchase" required></div>
        <div class="field"><label>Sale Price</label><input type="number" step="0.01" id="partSale" required></div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('partModalBg')">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- MOBILE STOCK MODAL -->
<div class="modal-bg" id="mobileModalBg">
  <div class="modal">
    <h3 id="mobileModalTitle">Add Mobile</h3>
    <form id="mobileForm">
      <input type="hidden" id="mobileId">
      <div class="field"><label>Phone Type</label>
        <select id="mobilePhoneType">
          <option value="smartphone">Smartphone</option>
          <option value="button">Button Phone</option>
        </select>
      </div>
      <div class="field-row">
        <div class="field"><label>Brand</label><input type="text" id="mobileBrand" placeholder="e.g. Samsung, Nokia" required></div>
        <div class="field"><label>Model</label><input type="text" id="mobileModel" placeholder="e.g. Galaxy A15" required></div>
      </div>
      <div class="field"><label>IMEI (optional)</label><input type="text" id="mobileImei"></div>
      <div class="field-row">
        <div class="field"><label>Quantity</label><input type="number" id="mobileQty" required></div>
        <div class="field"><label>Reorder Level</label><input type="number" id="mobileReorder" value="2" required></div>
      </div>
      <div class="field-row">
        <div class="field"><label>Purchase Price</label><input type="number" step="0.01" id="mobilePurchase" required></div>
        <div class="field"><label>Sale Price</label><input type="number" step="0.01" id="mobileSale" required></div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('mobileModalBg')">Cancel</button>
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
      <div class="field" id="jobPartsField" style="display:none;"><label>Parts Used</label><input type="text" id="jobParts" placeholder="e.g. Display, Battery"></div>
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
    <h3 id="txnModalTitle">New Entry</h3>
    <form id="txnForm">
      <input type="hidden" id="txnType" value="sale">
      <div class="field"><label>Category</label>
        <select id="txnSource">
          <option value="accessories">Accessories</option><option value="parts">Mobile Parts</option><option value="mobile">Mobile</option><option value="other">Other</option>
        </select>
      </div>
      <div class="field"><label id="txnNameLabel">Item / Description</label><input type="text" id="txnName" required></div>
      <div class="field-row">
        <div class="field"><label>Quantity</label><input type="number" id="txnQty" value="1" required></div>
        <div class="field"><label>Amount</label><input type="number" step="0.01" id="txnAmount" required></div>
      </div>
      <div class="field-row" id="txnCustomerRow" style="display:none;">
        <div class="field"><label>Customer Name</label><input type="text" id="txnCustomerName"></div>
        <div class="field"><label>Customer Phone</label><input type="text" id="txnCustomerPhone"></div>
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

<!-- PRINT CHOICE MODAL -->
<div class="modal-bg" id="printChoiceModalBg">
  <div class="modal">
    <h3>Print Invoice?</h3>
    <p style="color:var(--gray);font-size:13px;margin-bottom:14px;">Sale recorded successfully. Choose a printer format below or skip.</p>
    <div class="print-choice">
      <div class="print-choice-btn" onclick="printInvoice('thermal')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
        <p>Thermal Printer</p>
      </div>
      <div class="print-choice-btn" onclick="printInvoice('a4')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
        <p>A4 Printer</p>
      </div>
    </div>
    <div class="modal-actions">
      <button type="button" class="btn outline" onclick="closeModal('printChoiceModalBg')">Skip</button>
    </div>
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

<!-- HIDDEN PRINT AREA -->
<div id="invoicePrintArea" style="display:none;"></div>

<svg style="display:none">
  <symbol id="icon-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></symbol>
  <symbol id="icon-display" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="18" x2="12" y2="21"/></symbol>
  <symbol id="icon-phone" viewBox="0 0 24 24"><rect x="6" y="2" width="12" height="20" rx="2"/><line x1="10" y1="18" x2="14" y2="18"/></symbol>
  <symbol id="icon-plug" viewBox="0 0 24 24"><path d="M9 2v6M15 2v6M6 8h12l-1 6a5 5 0 0 1-10 0L6 8z"/><path d="M12 18v4"/></symbol>
  <symbol id="icon-exchange" viewBox="0 0 24 24"><path d="M7 10l-4 4 4 4"/><path d="M3 14h13a5 5 0 0 0 5-5"/><path d="M17 14l4-4-4-4"/><path d="M21 10H8a5 5 0 0 0-5 5"/></symbol>
  <symbol id="icon-menu" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></symbol>
  <symbol id="icon-plus" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></symbol>
  <symbol id="icon-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></symbol>
  <symbol id="icon-trash" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></symbol>
  <symbol id="icon-chart" viewBox="0 0 24 24"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></symbol>
  <symbol id="icon-wallet" viewBox="0 0 24 24"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h3v-4z"/></symbol>
  <symbol id="icon-logout" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></symbol>
  <symbol id="icon-tool" viewBox="0 0 24 24"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L2 19l3 3 7.3-7.3a4 4 0 0 0 5.4-5.4l-3 3-3-3z"/></symbol>
  <symbol id="icon-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
  <symbol id="icon-truck" viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></symbol>
  <symbol id="icon-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></symbol>
  <symbol id="icon-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></symbol>
  <symbol id="icon-download" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></symbol>
  <symbol id="icon-refresh" viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></symbol>
  <symbol id="icon-alert" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></symbol>
  <symbol id="icon-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></symbol>
  <symbol id="icon-shop" viewBox="0 0 24 24"><path d="M3 9l1-5h16l1 5"/><path d="M3 9v11a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V9"/><path d="M9 21V13h6v8"/></symbol>
  <symbol id="icon-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></symbol>
  <symbol id="icon-print" viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></symbol>
</svg>

<script>
const API = 'api.php';
const ROLE = '<?php echo $role; ?>';
let currentTxnFilter = 'all';
let currentJobFilter = 'all';
let customersCache = [];
let appSettings = { shop_name:'Mobile Service POS', shop_address:'', shop_phone:'', currency_symbol:'৳', print_type:'a4' };
let lastSavedTxnId = null;

window.addEventListener('load', function(){
  document.getElementById('pageLoader').classList.add('hide');
});
setTimeout(function(){
  const loader = document.getElementById('pageLoader');
  if (loader) loader.classList.add('hide');
}, 4000);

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
function fmt(n){ return (appSettings.currency_symbol||'৳') + ' ' + Number(n).toLocaleString(); }

/* ---------- SETTINGS LOAD ---------- */
async function loadAppSettings(){
  try{
    const res = await fetch(`${API}?module=settings&action=get`);
    const d = await res.json();
    if(d.success && d.data){
      appSettings = { ...appSettings, ...d.data };
      document.getElementById('sidebarShopName').innerText = appSettings.shop_name || 'Mobile Service POS';
      if(document.getElementById('settingShopName')){
        document.getElementById('settingShopName').value = appSettings.shop_name || '';
        document.getElementById('settingShopPhone').value = appSettings.shop_phone || '';
        document.getElementById('settingCurrency').value = appSettings.currency_symbol || '৳';
        document.getElementById('settingShopAddress').value = appSettings.shop_address || '';
        document.getElementById('settingPrintType').value = appSettings.print_type || 'a4';
      }
    }
  } catch(err){ console.error(err); }
}

/* ---------- NAVIGATION ---------- */
const titles = {
  dashboard:['Dashboard','Overview of your workshop'],
  accessories:['Accessories Stock','Chargers, covers, headphones and more'],
  parts:['Mobile Parts Stock','Displays, batteries, speakers and more'],
  mobile:['Mobile Stock','Button phones and smartphones'],
  jobs:['Service Jobs','Track repair jobs'],
  customers:['Customers','Manage customer records'],
  suppliers:['Suppliers','Manage supplier records'],
  purchase:['Purchase','Stock purchase ledger'],
  sale:['Sale','Sales ledger and invoicing'],
  expense:['Expense','Business expense ledger'],
  reports:['Reports','Business insights'],
  settings:['Settings','Shop, staff, backup and system info']
};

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
  if(tab==='accessories') loadAccessories();
  if(tab==='parts') loadParts();
  if(tab==='mobile') loadMobiles();
  if(tab==='jobs'){ loadCustomersForSelect(); loadJobs(); }
  if(tab==='customers') loadCustomers();
  if(tab==='suppliers') loadSuppliers();
  if(tab==='purchase') loadTransactionsByType('purchase');
  if(tab==='sale') loadTransactionsByType('sale');
  if(tab==='expense') loadTransactionsByType('expense');
  if(tab==='settings') loadStaff();
}

const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
document.getElementById('menuBtn').addEventListener('click', ()=>{ sidebar.classList.add('open'); overlay.classList.add('show'); });
overlay.addEventListener('click', closeSidebar);
function closeSidebar(){ sidebar.classList.remove('open'); overlay.classList.remove('show'); }

/* ---------- SETTINGS SUB-TABS ---------- */
document.querySelectorAll('.settings-tab').forEach(tab=>{
  tab.addEventListener('click', ()=>{
    document.querySelectorAll('.settings-tab').forEach(t=>t.classList.remove('active'));
    tab.classList.add('active');
    document.querySelectorAll('.settings-panel').forEach(p=>p.classList.remove('active'));
    const panel = document.getElementById('settings-'+tab.dataset.settingstab);
    panel.classList.add('active');
    gsap.fromTo(panel, {opacity:0, y:8}, {opacity:1, y:0, duration:.3});
  });
});

if(document.getElementById('shopSettingsForm')){
  document.getElementById('shopSettingsForm').addEventListener('submit', async e=>{
    e.preventDefault();
    const fd = new FormData();
    fd.append('shop_name', document.getElementById('settingShopName').value);
    fd.append('shop_phone', document.getElementById('settingShopPhone').value);
    fd.append('currency_symbol', document.getElementById('settingCurrency').value);
    fd.append('shop_address', document.getElementById('settingShopAddress').value);
    fd.append('print_type', document.getElementById('settingPrintType').value);
    const res = await fetch(`${API}?module=settings&action=update`, {method:'POST', body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadAppSettings(); } else { toast(d.message,'error'); }
  });
}

/* ---------- DASHBOARD ---------- */
async function loadDashboard(){
  try{
    const res = await fetch(`${API}?module=dashboard&action=summary`);
    const d = await res.json();
    if(checkAuth(d)) return;
    if(!d.success) return;

    const cards = [
      {icon:'icon-wallet', cls:'i-blue', label:'Total Purchase', value:fmt(d.totalPurchase)},
      {icon:'icon-wallet', cls:'i-green', label:'Total Sale', value:fmt(d.totalSale)},
      {icon:'icon-wallet', cls:'i-red', label:'Total Expense', value:fmt(d.totalExpense)},
      {icon:'icon-chart', cls:'i-amber', label:'Net Profit', value:fmt(d.profit)},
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
    row.innerHTML = statuses.map(s=>`<div class="job-pill"><span>${(d.jobStats && d.jobStats[s]) || 0}</span><small>${s}</small></div>`).join('');

    const lowList = document.getElementById('lowStockList');
    if(!d.lowStock || d.lowStock.length===0){
      lowList.innerHTML = `<div class="empty">All stock levels are healthy</div>`;
    } else {
      lowList.innerHTML = d.lowStock.map(item=>`
        <div class="low-stock-item">
          <span>${item.model} <small style="color:var(--gray);">(${item.category})</small></span>
          <span class="low-tag">${item.quantity} left</span>
        </div>`).join('');
    }

    loadChart();
    loadStaffChart();
  } catch(err){ console.error(err); }
}

let chartInstance;
async function loadChart(){
  try{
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
  } catch(err){ console.error(err); }
}

let staffChartInstance;
async function loadStaffChart(){
  try{
    const res = await fetch(`${API}?module=dashboard&action=salesbyuser`);
    const d = await res.json();
    if(checkAuth(d)) return;
    if(!d.success) return;

    const canvas = document.getElementById('staffChart');
    if(!canvas) return;
    const ctx = canvas.getContext('2d');
    if(staffChartInstance) staffChartInstance.destroy();

    if(!d.data || d.data.length===0){
      ctx.clearRect(0,0,canvas.width,canvas.height);
      return;
    }

    staffChartInstance = new Chart(ctx, {
      type:'bar',
      data:{
        labels: d.data.map(r=>r.created_by_name),
        datasets:[{
          label:'Total Sales', data: d.data.map(r=>Number(r.total)),
          backgroundColor:'#3b6ef5', borderRadius:6
        }]
      },
      options:{
        indexAxis:'y', responsive:true, maintainAspectRatio:false,
        plugins:{legend:{display:false}},
        scales:{x:{beginAtZero:true, grid:{color:'#f0f3f9'}}, y:{grid:{display:false}}}
      }
    });
  } catch(err){ console.error(err); }
}

/* ---------- ACCESSORIES ---------- */
async function loadAccessories(){
  const res = await fetch(`${API}?module=accessories&action=list`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('accessoriesBody');
  if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="6" class="empty">No records found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td>${r.model}</td><td>${r.quantity}</td>
      <td>${fmt(r.purchase_price)}</td><td>${fmt(r.sale_price)}</td><td>${r.reorder_level}</td>
      <td class="action-btns">
        <button class="icon-btn" onclick='editAccessory(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-edit"/></svg></button>
        <button class="icon-btn del" onclick="deleteAccessory(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>
      </td>
    </tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}
function openAccessoryModal(data=null){
  if(data){
    document.getElementById('accessoryModalTitle').innerText = 'Update Accessory';
    document.getElementById('accessoryId').value = data.id;
    document.getElementById('accessoryModel').value = data.model;
    document.getElementById('accessoryQty').value = data.quantity;
    document.getElementById('accessoryReorder').value = data.reorder_level;
    document.getElementById('accessoryPurchase').value = data.purchase_price;
    document.getElementById('accessorySale').value = data.sale_price;
  } else {
    document.getElementById('accessoryModalTitle').innerText = 'Add Accessory';
    document.getElementById('accessoryForm').reset();
    document.getElementById('accessoryId').value = '';
    document.getElementById('accessoryReorder').value = 5;
  }
  openModal('accessoryModalBg');
}
function editAccessory(data){ openAccessoryModal(data); }
function deleteAccessory(id){
  confirmDelete(async ()=>{
    const fd = new FormData(); fd.append('id', id);
    const res = await fetch(`${API}?module=accessories&action=delete`, {method:'POST', body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadAccessories(); } else { toast(d.message,'error'); }
  });
}
document.getElementById('accessoryForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const id = document.getElementById('accessoryId').value;
  const fd = new FormData();
  fd.append('model', document.getElementById('accessoryModel').value);
  fd.append('quantity', document.getElementById('accessoryQty').value);
  fd.append('reorder_level', document.getElementById('accessoryReorder').value);
  fd.append('purchase_price', document.getElementById('accessoryPurchase').value);
  fd.append('sale_price', document.getElementById('accessorySale').value);
  let url = `${API}?module=accessories&action=add`;
  if(id){ fd.append('id', id); url = `${API}?module=accessories&action=update`; }
  const res = await fetch(url, {method:'POST', body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('accessoryModalBg'); loadAccessories(); } else { toast(d.message,'error'); }
});

/* ---------- MOBILE PARTS ---------- */
async function loadParts(){
  const res = await fetch(`${API}?module=parts&action=list`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('partsBody');
  if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="7" class="empty">No records found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td><span class="badge ${r.category}">${r.category.replace('_',' ')}</span></td>
      <td>${r.model}</td><td>${r.quantity}</td>
      <td>${fmt(r.purchase_price)}</td><td>${fmt(r.sale_price)}</td><td>${r.reorder_level}</td>
      <td class="action-btns">
        <button class="icon-btn" onclick='editPart(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-edit"/></svg></button>
        <button class="icon-btn del" onclick="deletePart(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>
      </td>
    </tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}
function openPartModal(data=null){
  if(data){
    document.getElementById('partModalTitle').innerText = 'Update Mobile Part';
    document.getElementById('partId').value = data.id;
    document.getElementById('partCategory').value = data.category;
    document.getElementById('partModel').value = data.model;
    document.getElementById('partQty').value = data.quantity;
    document.getElementById('partReorder').value = data.reorder_level;
    document.getElementById('partPurchase').value = data.purchase_price;
    document.getElementById('partSale').value = data.sale_price;
  } else {
    document.getElementById('partModalTitle').innerText = 'Add Mobile Part';
    document.getElementById('partForm').reset();
    document.getElementById('partId').value = '';
    document.getElementById('partReorder').value = 5;
  }
  openModal('partModalBg');
}
function editPart(data){ openPartModal(data); }
function deletePart(id){
  confirmDelete(async ()=>{
    const fd = new FormData(); fd.append('id', id);
    const res = await fetch(`${API}?module=parts&action=delete`, {method:'POST', body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadParts(); } else { toast(d.message,'error'); }
  });
}
document.getElementById('partForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const id = document.getElementById('partId').value;
  const fd = new FormData();
  fd.append('category', document.getElementById('partCategory').value);
  fd.append('model', document.getElementById('partModel').value);
  fd.append('quantity', document.getElementById('partQty').value);
  fd.append('reorder_level', document.getElementById('partReorder').value);
  fd.append('purchase_price', document.getElementById('partPurchase').value);
  fd.append('sale_price', document.getElementById('partSale').value);
  let url = `${API}?module=parts&action=add`;
  if(id){ fd.append('id', id); url = `${API}?module=parts&action=update`; }
  const res = await fetch(url, {method:'POST', body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('partModalBg'); loadParts(); } else { toast(d.message,'error'); }
});

/* ---------- MOBILE STOCK ---------- */
async function loadMobiles(){
  const res = await fetch(`${API}?module=mobile&action=list`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('mobileBody');
  if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="8" class="empty">No records found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td><span class="badge ${r.phone_type}">${r.phone_type}</span></td>
      <td>${r.brand}</td><td>${r.model}</td><td>${r.imei||'-'}</td><td>${r.quantity}</td>
      <td>${fmt(r.purchase_price)}</td><td>${fmt(r.sale_price)}</td>
      <td class="action-btns">
        <button class="icon-btn" onclick='editMobile(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-edit"/></svg></button>
        <button class="icon-btn del" onclick="deleteMobile(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>
      </td>
    </tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}
function openMobileModal(data=null){
  if(data){
    document.getElementById('mobileModalTitle').innerText = 'Update Mobile';
    document.getElementById('mobileId').value = data.id;
    document.getElementById('mobilePhoneType').value = data.phone_type;
    document.getElementById('mobileBrand').value = data.brand;
    document.getElementById('mobileModel').value = data.model;
    document.getElementById('mobileImei').value = data.imei||'';
    document.getElementById('mobileQty').value = data.quantity;
    document.getElementById('mobileReorder').value = data.reorder_level;
    document.getElementById('mobilePurchase').value = data.purchase_price;
    document.getElementById('mobileSale').value = data.sale_price;
  } else {
    document.getElementById('mobileModalTitle').innerText = 'Add Mobile';
    document.getElementById('mobileForm').reset();
    document.getElementById('mobileId').value = '';
    document.getElementById('mobileReorder').value = 2;
  }
  openModal('mobileModalBg');
}
function editMobile(data){ openMobileModal(data); }
function deleteMobile(id){
  confirmDelete(async ()=>{
    const fd = new FormData(); fd.append('id', id);
    const res = await fetch(`${API}?module=mobile&action=delete`, {method:'POST', body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadMobiles(); } else { toast(d.message,'error'); }
  });
}
document.getElementById('mobileForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const id = document.getElementById('mobileId').value;
  const fd = new FormData();
  fd.append('phone_type', document.getElementById('mobilePhoneType').value);
  fd.append('brand', document.getElementById('mobileBrand').value);
  fd.append('model', document.getElementById('mobileModel').value);
  fd.append('imei', document.getElementById('mobileImei').value);
  fd.append('quantity', document.getElementById('mobileQty').value);
  fd.append('reorder_level', document.getElementById('mobileReorder').value);
  fd.append('purchase_price', document.getElementById('mobilePurchase').value);
  fd.append('sale_price', document.getElementById('mobileSale').value);
  let url = `${API}?module=mobile&action=add`;
  if(id){ fd.append('id', id); url = `${API}?module=mobile&action=update`; }
  const res = await fetch(url, {method:'POST', body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('mobileModalBg'); loadMobiles(); } else { toast(d.message,'error'); }
});

/* ---------- CUSTOMERS ---------- */
async function loadCustomers(){
  const res = await fetch(`${API}?module=customer&action=list`);
  const d = await res.json();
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
  const res = await fetch(`${API}?module=supplier&action=list`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('suppliersBody');
  if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="6" class="empty">No suppliers found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td>${r.name}</td><td>${r.phone||'-'}</td><td>${r.email||'-'}</td><td>${r.address||'-'}</td>
      <td>${fmt(r.due_amount)}</td>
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
  const res = await fetch(`${API}?module=job&action=list&status=${currentJobFilter}`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('jobsBody');
  if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="9" class="empty">No jobs found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td>${r.customer_name}<br><small style="color:var(--gray)">${r.customer_phone}</small></td>
      <td>${r.device_model}</td><td>${r.imei||'-'}</td>
      <td style="white-space:normal;max-width:180px;">${r.problem_description||'-'}</td>
      <td><span class="badge ${r.status}">${r.status}</span></td>
      <td>${fmt(r.estimated_cost)}</td><td>${fmt(r.final_cost)}</td><td>${r.technician||'-'}</td>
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

/* ---------- TRANSACTIONS (PURCHASE / SALE / EXPENSE) ---------- */
async function loadTransactionsByType(type){
  const res = await fetch(`${API}?module=transaction&action=list&type=${type}`);
  const d = await res.json();
  if(checkAuth(d)) return;

  if(type==='purchase'){
    const body = document.getElementById('purchaseBody');
    if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="7" class="empty">No purchase entries found</td></tr>`; return; }
    body.innerHTML = d.data.map(r=>`
      <tr>
        <td>${r.txn_date}</td><td>${r.item_name}</td><td>${r.item_source}</td><td>${r.quantity}</td>
        <td>${fmt(r.amount)}</td><td>${r.note||'-'}</td>
        <td class="action-btns">
          ${ROLE==='admin'?`<button class="icon-btn del" onclick="deleteTxn(${r.id},'purchase')"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>`:''}
        </td>
      </tr>`).join('');
    gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
  }

  if(type==='sale'){
    const body = document.getElementById('saleBody');
    if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="7" class="empty">No sale entries found</td></tr>`; return; }
    body.innerHTML = d.data.map(r=>`
      <tr>
        <td>${r.txn_date}</td><td>${r.item_name}</td>
        <td>${r.customer_name||'-'}${r.customer_phone?'<br><small style="color:var(--gray)">'+r.customer_phone+'</small>':''}</td>
        <td>${r.quantity}</td><td>${fmt(r.amount)}</td><td>${r.created_by_name||'-'}</td>
        <td class="action-btns">
          <button class="icon-btn print" onclick="showInvoiceChoice(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-print"/></svg></button>
          ${ROLE==='admin'?`<button class="icon-btn del" onclick="deleteTxn(${r.id},'sale')"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>`:''}
        </td>
      </tr>`).join('');
    gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
  }

  if(type==='expense'){
    const body = document.getElementById('expenseBody');
    if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="5" class="empty">No expense entries found</td></tr>`; return; }
    body.innerHTML = d.data.map(r=>`
      <tr>
        <td>${r.txn_date}</td><td>${r.item_name}</td><td>${fmt(r.amount)}</td><td>${r.note||'-'}</td>
        <td class="action-btns">
          ${ROLE==='admin'?`<button class="icon-btn del" onclick="deleteTxn(${r.id},'expense')"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>`:''}
        </td>
      </tr>`).join('');
    gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
  }
}

function openTxnModal(type){
  document.getElementById('txnType').value = type;
  document.getElementById('txnForm').reset();
  document.getElementById('txnDate').value = new Date().toISOString().slice(0,10);

  const titleMap = {purchase:'New Purchase Entry', sale:'New Sale Entry', expense:'New Expense Entry'};
  document.getElementById('txnModalTitle').innerText = titleMap[type];

  const sourceField = document.getElementById('txnSource').closest('.field');
  const customerRow = document.getElementById('txnCustomerRow');
  const nameLabel = document.getElementById('txnNameLabel');

  if(type==='expense'){
    sourceField.style.display='none';
    customerRow.style.display='none';
    nameLabel.innerText = 'Expense Description';
  } else if(type==='sale'){
    sourceField.style.display='block';
    customerRow.style.display='grid';
    nameLabel.innerText = 'Item / Description';
  } else {
    sourceField.style.display='block';
    customerRow.style.display='none';
    nameLabel.innerText = 'Item / Description';
  }
  openModal('txnModalBg');
}

function deleteTxn(id, type){
  confirmDelete(async ()=>{
    const fd = new FormData(); fd.append('id', id);
    const res = await fetch(`${API}?module=transaction&action=delete`, {method:'POST', body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadTransactionsByType(type); } else { toast(d.message,'error'); }
  });
}

document.getElementById('txnForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const type = document.getElementById('txnType').value;
  const fd = new FormData();
  fd.append('type', type);
  fd.append('item_source', type==='expense' ? 'other' : document.getElementById('txnSource').value);
  fd.append('item_name', document.getElementById('txnName').value);
  fd.append('quantity', document.getElementById('txnQty').value);
  fd.append('amount', document.getElementById('txnAmount').value);
  fd.append('txn_date', document.getElementById('txnDate').value);
  fd.append('note', document.getElementById('txnNote').value);
  if(type==='sale'){
    fd.append('customer_name', document.getElementById('txnCustomerName').value);
    fd.append('customer_phone', document.getElementById('txnCustomerPhone').value);
  }
  const res = await fetch(`${API}?module=transaction&action=add`, {method:'POST', body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){
    toast(d.message);
    closeModal('txnModalBg');
    loadTransactionsByType(type);
    if(document.getElementById('tab-dashboard').classList.contains('active')) loadDashboard();
    if(type==='sale' && d.id){
      lastSavedTxnId = d.id;
      setTimeout(()=>openModal('printChoiceModalBg'), 300);
    }
  } else { toast(d.message,'error'); }
});

/* ---------- INVOICE PRINTING ---------- */
function showInvoiceChoice(id){
  lastSavedTxnId = id;
  openModal('printChoiceModalBg');
}

async function printInvoice(printType){
  if(!lastSavedTxnId) return;
  const res = await fetch(`${API}?module=transaction&action=invoice&id=${lastSavedTxnId}`);
  const d = await res.json();
  if(checkAuth(d)) return;
  if(!d.success){ toast('Could not load invoice data','error'); return; }

  const txn = d.data;
  const s = d.settings || appSettings;
  const currency = s.currency_symbol || '৳';
  const total = Number(txn.amount).toLocaleString();
  const dateStr = txn.txn_date;

  let html = '';
  if(printType === 'thermal'){
    html = `
      <div style="width:280px;margin:0 auto;font-family:'Courier New',monospace;font-size:12px;color:#000;">
        <div style="text-align:center;margin-bottom:8px;">
          <div style="font-size:15px;font-weight:bold;">${s.shop_name || 'Mobile Service POS'}</div>
          <div>${s.shop_address || ''}</div>
          <div>${s.shop_phone ? 'Phone: '+s.shop_phone : ''}</div>
        </div>
        <div style="border-top:1px dashed #000;margin:6px 0;"></div>
        <div>Date: ${dateStr}</div>
        <div>Invoice #: ${txn.id}</div>
        <div>Customer: ${txn.customer_name || 'Walk-in'}</div>
        <div>Phone: ${txn.customer_phone || '-'}</div>
        <div style="border-top:1px dashed #000;margin:6px 0;"></div>
        <table style="width:100%;font-size:12px;">
          <tr><td>Item</td><td style="text-align:right;">Qty</td><td style="text-align:right;">Amount</td></tr>
          <tr><td>${txn.item_name}</td><td style="text-align:right;">${txn.quantity}</td><td style="text-align:right;">${currency}${total}</td></tr>
        </table>
        <div style="border-top:1px dashed #000;margin:6px 0;"></div>
        <div style="display:flex;justify-content:space-between;font-weight:bold;font-size:13px;">
          <span>TOTAL</span><span>${currency} ${total}</span>
        </div>
        <div style="border-top:1px dashed #000;margin:6px 0;"></div>
        <div style="text-align:center;margin-top:8px;">Thank you for your purchase!</div>
      </div>`;
  } else {
    html = `
      <div style="width:100%;max-width:700px;margin:0 auto;font-family:'Poppins',sans-serif;color:#1a1f2b;padding:30px;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px solid #3b6ef5;padding-bottom:16px;margin-bottom:20px;">
          <div>
            <div style="font-size:22px;font-weight:700;color:#3b6ef5;">${s.shop_name || 'Mobile Service POS'}</div>
            <div style="font-size:12.5px;color:#6b7280;margin-top:4px;">${s.shop_address || ''}</div>
            <div style="font-size:12.5px;color:#6b7280;">${s.shop_phone ? 'Phone: '+s.shop_phone : ''}</div>
          </div>
          <div style="text-align:right;">
            <div style="font-size:20px;font-weight:700;">INVOICE</div>
            <div style="font-size:12.5px;color:#6b7280;">Invoice #: ${txn.id}</div>
            <div style="font-size:12.5px;color:#6b7280;">Date: ${dateStr}</div>
          </div>
        </div>
        <div style="margin-bottom:20px;">
          <div style="font-size:12px;color:#6b7280;text-transform:uppercase;margin-bottom:4px;">Bill To</div>
          <div style="font-size:14px;font-weight:600;">${txn.customer_name || 'Walk-in Customer'}</div>
          <div style="font-size:13px;color:#6b7280;">${txn.customer_phone || ''}</div>
        </div>
        <table style="width:100%;border-collapse:collapse;margin-bottom:20px;">
          <thead>
            <tr style="background:#eef4ff;">
              <th style="text-align:left;padding:10px;font-size:12.5px;">Item Description</th>
              <th style="text-align:right;padding:10px;font-size:12.5px;">Quantity</th>
              <th style="text-align:right;padding:10px;font-size:12.5px;">Amount</th>
            </tr>
          </thead>
          <tbody>
            <tr style="border-bottom:1px solid #e7ebf3;">
              <td style="padding:10px;font-size:13.5px;">${txn.item_name}</td>
              <td style="padding:10px;font-size:13.5px;text-align:right;">${txn.quantity}</td>
              <td style="padding:10px;font-size:13.5px;text-align:right;">${currency} ${total}</td>
            </tr>
          </tbody>
        </table>
        <div style="display:flex;justify-content:flex-end;">
          <div style="width:220px;">
            <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:16px;font-weight:700;border-top:2px solid #1a1f2b;">
              <span>TOTAL</span><span>${currency} ${total}</span>
            </div>
          </div>
        </div>
        <div style="margin-top:40px;text-align:center;color:#6b7280;font-size:12.5px;">Thank you for your business!</div>
      </div>`;
  }

  const area = document.getElementById('invoicePrintArea');
  area.innerHTML = html;
  closeModal('printChoiceModalBg');
  setTimeout(()=>{ window.print(); }, 200);
}

/* ---------- REPORTS ---------- */
async function loadTopSelling(){
  const from = document.getElementById('reportFrom').value;
  const to = document.getElementById('reportTo').value;
  const res = await fetch(`${API}?module=reports&action=topselling&from=${from}&to=${to}`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('reportBody');
  if(!d.success || d.data.length===0){ body.innerHTML = `<tr><td colspan="3" class="empty">No sales data found for this period</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`<tr><td>${r.item_name}</td><td>${r.qty}</td><td>${fmt(r.total)}</td></tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}
async function exportCSV(){
  const res = await fetch(`${API}?module=transaction&action=list&type=all`);
  const d = await res.json();
  if(!d.success || d.data.length===0){ toast('No data to export','error'); return; }
  const headers = Object.keys(d.data[0]);
  let csv = headers.join(',') + '\n';
  d.data.forEach(row=>{ csv += headers.map(h=>`"${(row[h]??'').toString().replace(/"/g,'""')}"`).join(',') + '\n'; });
  const blob = new Blob([csv], {type:'text/csv'});
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url; a.download = `transactions_export_${new Date().toISOString().slice(0,10)}.csv`;
  a.click(); URL.revokeObjectURL(url);
  toast('CSV file downloaded');
}

/* ---------- STAFF ---------- */
async function loadStaff(){
  const res = await fetch(`${API}?module=user&action=list`);
  const d = await res.json();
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
loadAppSettings();
loadDashboard();
</script>
</body>
</html>