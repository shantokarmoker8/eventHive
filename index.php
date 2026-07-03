<?php
$pageTitle = "Dashboard";
$pageSub = "Overview of your workshop";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
const API='api.php'; const CURRENCY='<?php echo $currency; ?>';
function fmt(n){ return CURRENCY+' '+Number(n).toLocaleString(); }

async function loadDashboard(){
  const res = await fetch(`${API}?module=dashboard&action=summary`);
  const d = await res.json();
  if(checkAuth(d)) return;
  if(!d.success) return;

  const cards=[
    {icon:'icon-download', cls:'i-blue', label:'Total Purchase', value:fmt(d.totalPurchase)},
    {icon:'icon-wallet', cls:'i-green', label:'Total Sale', value:fmt(d.totalSale)},
    {icon:'icon-exchange', cls:'i-red', label:'Total Expense', value:fmt(d.totalExpense)},
    {icon:'icon-chart', cls:'i-amber', label:'Net Profit', value:fmt(d.profit)},
  ];
  document.getElementById('statsGrid').innerHTML = cards.map(c=>`
    <div class="stat-card"><div class="info"><p>${c.label}</p><h3>${c.value}</h3></div>
    <div class="stat-icon ${c.cls}"><svg class="icon"><use href="#${c.icon}"/></svg></div></div>`).join('');
  gsap.fromTo('.stat-card',{opacity:0,y:14},{opacity:1,y:0,duration:.45,stagger:.07});

  const statuses=['received','diagnosing','repairing','ready','delivered'];
  document.getElementById('jobStatusRow').innerHTML = statuses.map(s=>`<div class="job-pill"><span>${(d.jobStats&&d.jobStats[s])||0}</span><small>${s}</small></div>`).join('');

  const lowList = document.getElementById('lowStockList');
  lowList.innerHTML = (!d.lowStock||d.lowStock.length===0) ? `<div class="empty">All stock levels are healthy</div>` :
    d.lowStock.map(i=>`<div class="low-stock-item"><span>${i.model} <small style="color:var(--gray)">(${i.category})</small></span><span class="low-tag">${i.quantity} left</span></div>`).join('');

  loadChart(); loadStaffChart();
}

let chartInstance;
async function loadChart(){
  const res = await fetch(`${API}?module=dashboard&action=chart`);
  const d = await res.json();
  if(!d.success) return;
  const days=[]; for(let i=6;i>=0;i--){ const dt=new Date(); dt.setDate(dt.getDate()-i); days.push(dt.toISOString().slice(0,10)); }
  const build = t => days.map(day=>{ const f=d.data.find(x=>x.txn_date===day&&x.type===t); return f?Number(f.total):0; });
  const ctx = document.getElementById('mainChart').getContext('2d');
  if(chartInstance) chartInstance.destroy();
  chartInstance = new Chart(ctx,{type:'bar',data:{labels:days.map(d=>d.slice(5)),datasets:[
    {label:'Sale',data:build('sale'),backgroundColor:'#16a34a',borderRadius:6},
    {label:'Purchase',data:build('purchase'),backgroundColor:'#3b6ef5',borderRadius:6},
    {label:'Expense',data:build('expense'),backgroundColor:'#dc2626',borderRadius:6}]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom'}},scales:{y:{beginAtZero:true}}}});
}

let staffChartInstance;
async function loadStaffChart(){
  const res = await fetch(`${API}?module=dashboard&action=salesbyuser`);
  const d = await res.json();
  if(!d.success) return;
  const canvas = document.getElementById('staffChart');
  const ctx = canvas.getContext('2d');
  if(staffChartInstance) staffChartInstance.destroy();
  if(!d.data || d.data.length===0) return;
  staffChartInstance = new Chart(ctx,{type:'bar',data:{labels:d.data.map(r=>r.created_by_name),
    datasets:[{label:'Total Sales',data:d.data.map(r=>Number(r.total)),backgroundColor:'#3b6ef5',borderRadius:6}]},
    options:{indexAxis:'y',responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{x:{beginAtZero:true}}}});
}
loadDashboard();
</script>
</body>
</html>