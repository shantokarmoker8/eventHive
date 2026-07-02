<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$fullName = htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mobile Service POS</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Georgia&display=swap');

:root{
  --primary:#0e7c86;
  --secondary:#1a8f5c;
  --gold:#c8a15a;
  --dark:#1f2937;
  --gray:#6b7280;
  --bg:#f6f4ee;
  --card:#ffffff;
  --border:#dcd6c4;
  --radius:6px;
  --shadow:0 4px 18px rgba(31,41,55,.06);
}
*{margin:0;padding:0;box-sizing:border-box;font-family:Georgia,'Times New Roman',serif;}
body{background:var(--bg);color:var(--dark);overflow-x:hidden;}
.icon{width:19px;height:19px;stroke:currentColor;fill:none;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round;}
h1,h2,.brand-text,.stat-card .info h3{font-family:'Playfair Display',serif;}

/* Layout */
.app{display:flex;min-height:100vh;}
.sidebar{
  width:245px;background:linear-gradient(180deg,#0e5b63,var(--primary));
  color:#f5f2e9;padding:26px 16px;position:fixed;height:100vh;top:0;left:0;
  display:flex;flex-direction:column;gap:5px;transition:transform .3s ease;z-index:100;
  border-right:3px solid var(--gold);
}
.brand{display:flex;align-items:center;gap:10px;padding:0 6px 26px;font-weight:700;font-size:18px;border-bottom:1px solid rgba(255,255,255,.15);margin-bottom:16px;}
.brand-text{letter-spacing:.4px;}
.nav-item{
  display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:4px;
  color:#f5f2e9;text-decoration:none;cursor:pointer;font-size:14px;opacity:.88;transition:.25s;
  border-left:3px solid transparent;
}
.nav-item:hover{background:rgba(255,255,255,.08);}
.nav-item.active{background:rgba(255,255,255,.12);opacity:1;border-left:3px solid var(--gold);font-weight:bold;}
.sidebar-footer{margin-top:auto;padding-top:16px;border-top:1px solid rgba(255,255,255,.15);}
.user-box{display:flex;align-items:center;gap:10px;font-size:13px;padding:8px 6px;}
.user-box .avatar{width:32px;height:32px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;color:#1f2937;font-weight:bold;font-size:13px;}
.logout-link{display:flex;align-items:center;gap:10px;padding:10px 14px;color:#f5c9c9;text-decoration:none;font-size:13.5px;margin-top:6px;border-radius:4px;transition:.2s;}
.logout-link:hover{background:rgba(255,255,255,.08);}

.main{margin-left:245px;flex:1;padding:26px 30px;transition:.3s;}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;padding-bottom:14px;border-bottom:1px solid var(--border);}
.topbar h1{font-size:22px;font-weight:700;}
.menu-btn{display:none;background:var(--card);border:1px solid var(--border);border-radius:4px;padding:8px;cursor:pointer;}
.overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.35);z-index:90;}

/* Cards */
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;}
.stat-card{
  background:var(--card);border-radius:var(--radius);padding:20px;box-shadow:var(--shadow);
  display:flex;justify-content:space-between;align-items:center;border:1px solid var(--border);
  border-top:3px solid var(--gold);
}
.stat-card .info p{color:var(--gray);font-size:12.5px;margin-bottom:5px;text-transform:uppercase;letter-spacing:.4px;}
.stat-card .info h3{font-size:20px;font-weight:700;}
.stat-icon{width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;}
.bg-blue{background:var(--primary);}
.bg-green{background:var(--secondary);}
.bg-red{background:#a83232;}
.bg-dark{background:var(--dark);}

.panel{background:var(--card);border-radius:var(--radius);padding:22px;box-shadow:var(--shadow);border:1px solid var(--border);margin-bottom:20px;}
.panel h2{font-size:17px;margin-bottom:16px;display:flex;align-items:center;gap:9px;padding-bottom:12px;border-bottom:1px solid var(--border);}
.chart-wrap{height:280px;}

/* Section header */
.section-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--border);}
.section-head h2{border:none;margin:0;padding:0;}
.btn{
  display:flex;align-items:center;gap:8px;background:var(--primary);color:#fff;border:none;
  padding:10px 18px;border-radius:4px;cursor:pointer;font-size:13.5px;font-weight:bold;transition:.25s;
  letter-spacing:.3px;
}
.btn:hover{background:#0b636b;transform:translateY(-1px);}
.btn.green{background:var(--secondary);}
.btn.green:hover{background:#157a4d;}
.btn.outline{background:transparent;color:var(--gray);border:1px solid var(--border);}

/* Table */
.table-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;font-size:13.8px;}
thead th{text-align:left;color:var(--gray);font-weight:bold;padding:11px 12px;border-bottom:2px solid var(--gold);white-space:nowrap;text-transform:uppercase;font-size:12px;letter-spacing:.4px;}
tbody td{padding:12px;border-bottom:1px solid var(--border);white-space:nowrap;}
tbody tr{transition:.2s;}
tbody tr:hover{background:#f9f7f0;}
.badge{padding:4px 11px;border-radius:3px;font-size:11.5px;font-weight:bold;letter-spacing:.3px;text-transform:uppercase;}
.badge.sale{background:#dcefe3;color:#1a8f5c;}
.badge.purchase{background:#daedf0;color:#0e7c86;}
.badge.expense{background:#f4dede;color:#a83232;}
.action-btns{display:flex;gap:6px;}
.icon-btn{width:32px;height:32px;border-radius:4px;border:1px solid var(--border);background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--gray);transition:.2s;}
.icon-btn:hover{background:var(--bg);color:var(--primary);}
.icon-btn.del:hover{color:#a83232;border-color:#a83232;}

/* Filter tabs */
.filter-tabs{display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;}
.filter-tab{padding:8px 16px;border-radius:3px;border:1px solid var(--border);background:#fff;cursor:pointer;font-size:12.5px;color:var(--gray);letter-spacing:.3px;text-transform:uppercase;}
.filter-tab.active{background:var(--dark);color:#fff;border-color:var(--dark);}

/* Modal */
.modal-bg{display:none;position:fixed;inset:0;background:rgba(31,41,55,.5);z-index:200;align-items:center;justify-content:center;padding:16px;}
.modal{background:#fff;border-radius:var(--radius);padding:26px;width:100%;max-width:420px;border-top:4px solid var(--gold);}
.modal h3{margin-bottom:18px;font-size:17px;font-family:'Playfair Display',serif;}
.field{margin-bottom:15px;}
.field label{display:block;font-size:12px;color:var(--gray);margin-bottom:6px;text-transform:uppercase;letter-spacing:.4px;}
.field input,.field select,.field textarea{
  width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:4px;font-size:14px;outline:none;transition:.2s;font-family:Georgia,serif;
}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--primary);}
.modal-actions{display:flex;gap:10px;margin-top:20px;}
.modal-actions .btn{flex:1;justify-content:center;}

.empty{text-align:center;padding:40px 10px;color:var(--gray);font-style:italic;}
.toast{
  position:fixed;bottom:20px;right:20px;background:var(--dark);color:#fff;padding:12px 20px;
  border-radius:4px;font-size:13.5px;z-index:400;display:flex;align-items:center;gap:8px;box-shadow:var(--shadow);
  border-left:3px solid var(--gold);
}

.tab-content{display:none;}
.tab-content.active{display:block;}

/* Responsive */
@media(max-width:1024px){
  .grid{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:768px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;padding:18px;}
  .menu-btn{display:flex;}
  .grid{grid-template-columns:1fr;}
  .overlay.show{display:block;}
}
</style>
</head>
<body>

<div class="app">
  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <svg class="icon" style="width:24px;height:24px;stroke:#f5f2e9"><use href="#icon-phone"/></svg>
      <span class="brand-text">Mobile Service POS</span>
    </div>
    <div class="nav-item active" data-tab="dashboard">
      <svg class="icon"><use href="#icon-grid"/></svg> Dashboard
    </div>
    <div class="nav-item" data-tab="lcd">
      <svg class="icon"><use href="#icon-display"/></svg> LCD Stock
    </div>
    <div class="nav-item" data-tab="backcover">
      <svg class="icon"><use href="#icon-cover"/></svg> Back Cover Stock
    </div>
    <div class="nav-item" data-tab="accessories">
      <svg class="icon"><use href="#icon-plug"/></svg> Accessories Stock
    </div>
    <div class="nav-item" data-tab="transaction">
      <svg class="icon"><use href="#icon-exchange"/></svg> Purchase / Sale / Expense
    </div>

    <div class="sidebar-footer">
      <div class="user-box">
        <div class="avatar"><?php echo strtoupper(substr($fullName,0,1)); ?></div>
        <div><?php echo $fullName; ?></div>
      </div>
      <a href="logout.php" class="logout-link">
        <svg class="icon" style="width:16px;height:16px"><use href="#icon-logout"/></svg> Sign Out
      </a>
    </div>
  </aside>
  <div class="overlay" id="overlay"></div>

  <!-- MAIN -->
  <main class="main">
    <div class="topbar">
      <div style="display:flex;align-items:center;gap:12px;">
        <button class="menu-btn" id="menuBtn"><svg class="icon"><use href="#icon-menu"/></svg></button>
        <h1 id="pageTitle">Dashboard</h1>
      </div>
    </div>

    <!-- DASHBOARD -->
    <section class="tab-content active" id="tab-dashboard">
      <div class="grid" id="statsGrid"></div>
      <div class="panel">
        <h2><svg class="icon"><use href="#icon-chart"/></svg> Last 7 Days Overview</h2>
        <div class="chart-wrap"><canvas id="mainChart"></canvas></div>
      </div>
    </section>

    <!-- LCD -->
    <section class="tab-content" id="tab-lcd">
      <div class="panel">
        <div class="section-head">
          <h2><svg class="icon"><use href="#icon-display"/></svg> LCD Stock List</h2>
          <button class="btn" onclick="openStockModal('lcd')"><svg class="icon" style="width:15px;height:15px"><use href="#icon-plus"/></svg> Add Item</button>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Model</th><th>Quantity</th><th>Purchase Price</th><th>Sale Price</th><th>Action</th></tr></thead>
          <tbody id="lcdBody"></tbody>
        </table></div>
      </div>
    </section>

    <!-- BACK COVER -->
    <section class="tab-content" id="tab-backcover">
      <div class="panel">
        <div class="section-head">
          <h2><svg class="icon"><use href="#icon-cover"/></svg> Back Cover Stock List</h2>
          <button class="btn green" onclick="openStockModal('backcover')"><svg class="icon" style="width:15px;height:15px"><use href="#icon-plus"/></svg> Add Item</button>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Model</th><th>Quantity</th><th>Purchase Price</th><th>Sale Price</th><th>Action</th></tr></thead>
          <tbody id="backcoverBody"></tbody>
        </table></div>
      </div>
    </section>

    <!-- ACCESSORIES -->
    <section class="tab-content" id="tab-accessories">
      <div class="panel">
        <div class="section-head">
          <h2><svg class="icon"><use href="#icon-plug"/></svg> Accessories Stock List</h2>
          <button class="btn" onclick="openStockModal('accessories')"><svg class="icon" style="width:15px;height:15px"><use href="#icon-plus"/></svg> Add Item</button>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th>Name</th><th>Quantity</th><th>Purchase Price</th><th>Sale Price</th><th>Action</th></tr></thead>
          <tbody id="accessoriesBody"></tbody>
        </table></div>
      </div>
    </section>

    <!-- TRANSACTION -->
    <section class="tab-content" id="tab-transaction">
      <div class="panel">
        <div class="section-head">
          <h2><svg class="icon"><use href="#icon-exchange"/></svg> Purchase / Sale / Expense Ledger</h2>
          <button class="btn" onclick="openTxnModal()"><svg class="icon" style="width:15px;height:15px"><use href="#icon-plus"/></svg> New Entry</button>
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
  </main>
</div>

<!-- STOCK MODAL -->
<div class="modal-bg" id="stockModalBg">
  <div class="modal">
    <h3 id="stockModalTitle">Add New Item</h3>
    <form id="stockForm">
      <input type="hidden" id="stockId">
      <input type="hidden" id="stockModule">
      <div class="field"><label id="stockNameLabel">Model / Name</label><input type="text" id="stockModel" required></div>
      <div class="field"><label>Quantity</label><input type="number" id="stockQty" required></div>
      <div class="field"><label>Purchase Price</label><input type="number" step="0.01" id="stockPurchase" required></div>
      <div class="field"><label>Sale Price</label><input type="number" step="0.01" id="stockSale" required></div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('stockModalBg')">Cancel</button>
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
      <div class="field"><label>Type</label>
        <select id="txnType">
          <option value="sale">Sale</option>
          <option value="purchase">Purchase</option>
          <option value="expense">Expense</option>
        </select>
      </div>
      <div class="field"><label>Category</label>
        <select id="txnSource">
          <option value="lcd">LCD</option>
          <option value="backcover">Back Cover</option>
          <option value="accessories">Accessories</option>
          <option value="other">Other</option>
        </select>
      </div>
      <div class="field"><label>Item / Description</label><input type="text" id="txnName" required></div>
      <div class="field"><label>Quantity</label><input type="number" id="txnQty" value="1" required></div>
      <div class="field"><label>Amount</label><input type="number" step="0.01" id="txnAmount" required></div>
      <div class="field"><label>Date</label><input type="date" id="txnDate" required></div>
      <div class="field"><label>Note (optional)</label><textarea id="txnNote" rows="2"></textarea></div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('txnModalBg')">Cancel</button>
        <button type="submit" class="btn green">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- SVG ICON SPRITE -->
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
</svg>

<script>
const API = 'api.php';
let currentTxnFilter = 'all';

/* ---------- NAVIGATION ---------- */
const titles = {dashboard:'Dashboard', lcd:'LCD Stock', backcover:'Back Cover Stock', accessories:'Accessories Stock', transaction:'Purchase / Sale / Expense'};

document.querySelectorAll('.nav-item').forEach(item=>{
  item.addEventListener('click', ()=>{
    document.querySelectorAll('.nav-item').forEach(i=>i.classList.remove('active'));
    item.classList.add('active');
    const tab = item.dataset.tab;
    document.querySelectorAll('.tab-content').forEach(t=>t.classList.remove('active'));
    const target = document.getElementById('tab-'+tab);
    target.classList.add('active');
    document.getElementById('pageTitle').innerText = titles[tab];
    gsap.fromTo(target, {opacity:0, y:14}, {opacity:1, y:0, duration:.45, ease:'power2.out'});
    closeSidebar();
    loadTab(tab);
  });
});

function loadTab(tab){
  if(tab==='dashboard') loadDashboard();
  if(tab==='lcd') loadStock('lcd');
  if(tab==='backcover') loadStock('backcover');
  if(tab==='accessories') loadStock('accessories');
  if(tab==='transaction') loadTransactions();
}

/* mobile sidebar */
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
document.getElementById('menuBtn').addEventListener('click', ()=>{
  sidebar.classList.add('open'); overlay.classList.add('show');
});
overlay.addEventListener('click', closeSidebar);
function closeSidebar(){ sidebar.classList.remove('open'); overlay.classList.remove('show'); }

/* ---------- TOAST ---------- */
function toast(msg){
  const t = document.createElement('div');
  t.className='toast';
  t.innerHTML = '<svg class="icon" style="width:15px;height:15px;stroke:#fff"><use href="#icon-check"/></svg>'+msg;
  document.body.appendChild(t);
  gsap.fromTo(t,{opacity:0,y:20},{opacity:1,y:0,duration:.3});
  setTimeout(()=>{ gsap.to(t,{opacity:0,y:20,duration:.3,onComplete:()=>t.remove()}); },2200);
}

/* ---------- AUTH ERROR HANDLER ---------- */
function checkAuth(d){
  if(d && d.message === 'Session expired. Please sign in again.'){
    window.location.href = 'login.php';
    return true;
  }
  return false;
}

/* ---------- DASHBOARD ---------- */
async function loadDashboard(){
  const res = await fetch(`${API}?module=dashboard&action=summary`);
  const d = await res.json();
  if(checkAuth(d)) return;
  if(!d.success) return;

  const cards = [
    {icon:'icon-wallet', bg:'bg-blue', label:'Total Purchase', value:'$ '+Number(d.totalPurchase).toLocaleString()},
    {icon:'icon-wallet', bg:'bg-green', label:'Total Sale', value:'$ '+Number(d.totalSale).toLocaleString()},
    {icon:'icon-wallet', bg:'bg-red', label:'Total Expense', value:'$ '+Number(d.totalExpense).toLocaleString()},
    {icon:'icon-chart', bg:'bg-dark', label:'Net Profit', value:'$ '+Number(d.profit).toLocaleString()},
  ];
  const grid = document.getElementById('statsGrid');
  grid.innerHTML = cards.map(c=>`
    <div class="stat-card">
      <div class="info"><p>${c.label}</p><h3>${c.value}</h3></div>
      <div class="stat-icon ${c.bg}"><svg class="icon" style="stroke:#fff"><use href="#${c.icon}"/></svg></div>
    </div>`).join('');
  gsap.fromTo('.stat-card',{opacity:0,y:16},{opacity:1,y:0,duration:.5,stagger:.08,ease:'power2.out'});

  loadChart();
}

let chartInstance;
async function loadChart(){
  const res = await fetch(`${API}?module=dashboard&action=chart`);
  const d = await res.json();
  if(checkAuth(d)) return;
  if(!d.success) return;

  const days = [];
  for(let i=6;i>=0;i--){
    const dt = new Date(); dt.setDate(dt.getDate()-i);
    days.push(dt.toISOString().slice(0,10));
  }
  const build = type => days.map(day=>{
    const found = d.data.find(x=>x.txn_date===day && x.type===type);
    return found ? Number(found.total) : 0;
  });

  const ctx = document.getElementById('mainChart').getContext('2d');
  if(chartInstance) chartInstance.destroy();
  chartInstance = new Chart(ctx, {
    type:'bar',
    data:{
      labels:days.map(d=>d.slice(5)),
      datasets:[
        {label:'Sale', data:build('sale'), backgroundColor:'#1a8f5c', borderRadius:4},
        {label:'Purchase', data:build('purchase'), backgroundColor:'#0e7c86', borderRadius:4},
        {label:'Expense', data:build('expense'), backgroundColor:'#a83232', borderRadius:4},
      ]
    },
    options:{
      responsive:true, maintainAspectRatio:false,
      plugins:{legend:{position:'bottom', labels:{font:{family:'Georgia'}}}},
      scales:{y:{beginAtZero:true, grid:{color:'#eae6d8'}}, x:{grid:{display:false}}}
    }
  });
}

/* ---------- STOCK CRUD ---------- */
async function loadStock(module){
  const res = await fetch(`${API}?module=${module}&action=list`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById(module+'Body');
  if(!d.success || d.data.length===0){
    body.innerHTML = `<tr><td colspan="5" class="empty">No records found</td></tr>`;
    return;
  }
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td>${r.model}</td>
      <td>${r.quantity}</td>
      <td>$ ${Number(r.purchase_price).toLocaleString()}</td>
      <td>$ ${Number(r.sale_price).toLocaleString()}</td>
      <td class="action-btns">
        <button class="icon-btn" onclick='editStock("${module}", ${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-edit"/></svg></button>
        <button class="icon-btn del" onclick="deleteStock('${module}', ${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>
      </td>
    </tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.35,stagger:.03});
}

function openStockModal(module, data=null){
  document.getElementById('stockModule').value = module;
  document.getElementById('stockNameLabel').innerText = module==='accessories' ? 'Name' : 'Model';
  if(data){
    document.getElementById('stockModalTitle').innerText = 'Update Item';
    document.getElementById('stockId').value = data.id;
    document.getElementById('stockModel').value = data.model;
    document.getElementById('stockQty').value = data.quantity;
    document.getElementById('stockPurchase').value = data.purchase_price;
    document.getElementById('stockSale').value = data.sale_price;
  } else {
    document.getElementById('stockModalTitle').innerText = 'Add New Item';
    document.getElementById('stockForm').reset();
    document.getElementById('stockId').value = '';
  }
  openModal('stockModalBg');
}
function editStock(module, data){ openStockModal(module, data); }

async function deleteStock(module, id){
  if(!confirm('Are you sure you want to delete this item?')) return;
  const fd = new FormData(); fd.append('id', id);
  const res = await fetch(`${API}?module=${module}&action=delete`, {method:'POST', body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); loadStock(module); }
}

document.getElementById('stockForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const module = document.getElementById('stockModule').value;
  const id = document.getElementById('stockId').value;
  const fd = new FormData();
  fd.append('model', document.getElementById('stockModel').value);
  fd.append('quantity', document.getElementById('stockQty').value);
  fd.append('purchase_price', document.getElementById('stockPurchase').value);
  fd.append('sale_price', document.getElementById('stockSale').value);
  let url = `${API}?module=${module}&action=add`;
  if(id){ fd.append('id', id); url = `${API}?module=${module}&action=update`; }
  const res = await fetch(url, {method:'POST', body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('stockModalBg'); loadStock(module); }
});

/* ---------- TRANSACTIONS ---------- */
async function loadTransactions(){
  const res = await fetch(`${API}?module=transaction&action=list&type=${currentTxnFilter}`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('txnBody');
  if(!d.success || d.data.length===0){
    body.innerHTML = `<tr><td colspan="7" class="empty">No entries found</td></tr>`;
    return;
  }
  const typeLabel = {sale:'Sale', purchase:'Purchase', expense:'Expense'};
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td>${r.txn_date}</td>
      <td><span class="badge ${r.type}">${typeLabel[r.type]}</span></td>
      <td>${r.item_name}</td>
      <td>${r.quantity}</td>
      <td>$ ${Number(r.amount).toLocaleString()}</td>
      <td>${r.note||'-'}</td>
      <td class="action-btns">
        <button class="icon-btn del" onclick="deleteTxn(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>
      </td>
    </tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.35,stagger:.03});
}

document.querySelectorAll('.filter-tab').forEach(tab=>{
  tab.addEventListener('click', ()=>{
    document.querySelectorAll('.filter-tab').forEach(t=>t.classList.remove('active'));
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

async function deleteTxn(id){
  if(!confirm('Are you sure you want to delete this entry?')) return;
  const fd = new FormData(); fd.append('id', id);
  const res = await fetch(`${API}?module=transaction&action=delete`, {method:'POST', body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); loadTransactions(); }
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
  if(d.success){ toast(d.message); closeModal('txnModalBg'); loadTransactions(); if(document.getElementById('tab-dashboard').classList.contains('active')) loadDashboard(); }
});

/* ---------- MODAL HELPERS ---------- */
function openModal(id){
  const bg = document.getElementById(id);
  bg.style.display='flex';
  gsap.fromTo(bg.querySelector('.modal'),{opacity:0,y:20,scale:.96},{opacity:1,y:0,scale:1,duration:.35,ease:'power2.out'});
}
function closeModal(id){
  const bg = document.getElementById(id);
  gsap.to(bg.querySelector('.modal'),{opacity:0,y:20,scale:.96,duration:.25,onComplete:()=>bg.style.display='none'});
}

/* ---------- INIT ---------- */
loadDashboard();
</script>
</body>
</html>