<?php
$pageTitle = "Dashboard";
$pageSub = "Overview of your workshop";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>
<style>
.dash-wrap{display:flex;flex-direction:column;gap:14px;}
.dash-row1{display:grid;grid-template-columns:1.4fr 1fr;gap:14px;}
.stat-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;}
.stat-box{background:#fff;border:1px solid #e7ebf3;border-radius:14px;padding:14px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 1px 3px rgba(26,31,43,.04);}
.stat-box .label{font-size:11px;color:#6b7280;font-weight:500;margin-bottom:5px;}
.stat-box .value{font-size:16px;font-weight:700;color:#1a1f2b;}
.stat-icon-box{width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.job-box{background:#fff;border:1px solid #e7ebf3;border-radius:14px;padding:16px;box-shadow:0 1px 3px rgba(26,31,43,.04);}
.job-box h3{font-size:13.5px;font-weight:600;margin-bottom:12px;display:flex;align-items:center;gap:7px;color:#1a1f2b;}
.job-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:8px;}
.job-pill-box{background:#fafbfd;border:1px solid #e7ebf3;border-radius:10px;padding:10px 4px;text-align:center;}
.job-pill-box .num{font-size:16px;font-weight:700;color:#1a1f2b;display:block;}
.job-pill-box .lbl{font-size:9.5px;color:#6b7280;text-transform:capitalize;display:block;margin-top:2px;}
.dash-row2{display:grid;grid-template-columns:1.5fr 1fr;gap:14px;}
.chart-box{background:#fff;border:1px solid #e7ebf3;border-radius:14px;padding:16px;box-shadow:0 1px 3px rgba(26,31,43,.04);}
.chart-box-head{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:12px;}
.chart-box-head h3{font-size:13.5px;font-weight:600;margin:0;display:flex;align-items:center;gap:7px;color:#1a1f2b;}
.period-btns{display:flex;gap:6px;}
.period-btn{padding:6px 11px;font-size:11px;border-radius:8px;border:1px solid #e7ebf3;background:#fff;cursor:pointer;color:#6b7280;font-weight:600;}
.period-btn.on{background:#3b6ef5;color:#fff;border-color:#3b6ef5;}
.chart-canvas-wrap{height:210px;position:relative;}
.product-box{background:#fff;border:1px solid #e7ebf3;border-radius:14px;padding:16px;box-shadow:0 1px 3px rgba(26,31,43,.04);}
.product-box h3{font-size:13.5px;font-weight:600;margin-bottom:12px;display:flex;align-items:center;gap:7px;color:#1a1f2b;}
.product-scroll{max-height:190px;overflow-y:auto;}
.ptable{width:100%;border-collapse:collapse;font-size:12.5px;}
.ptable thead th{text-align:left;color:#6b7280;font-weight:600;padding:8px 10px;border-bottom:1.5px solid #e7ebf3;font-size:10.5px;text-transform:uppercase;background:#fafbfd;position:sticky;top:0;}
.ptable tbody td{padding:9px 10px;border-bottom:1px solid #e7ebf3;color:#1a1f2b;}
.ptable .profit-pos{color:#16a34a;font-weight:700;}
.ptable .profit-neg{color:#dc2626;font-weight:700;}
.pempty{text-align:center;padding:24px;color:#6b7280;font-size:12.5px;}
.due-box{background:#fff;border:1px solid #e7ebf3;border-radius:14px;padding:16px;box-shadow:0 1px 3px rgba(26,31,43,.04);}
.due-box h3{font-size:13.5px;font-weight:600;margin-bottom:12px;display:flex;align-items:center;gap:7px;color:#1a1f2b;}
.due-total{background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:10px 14px;margin-bottom:10px;font-size:13px;font-weight:700;color:#dc2626;}
.due-scroll{max-height:160px;overflow-y:auto;}
.due-item{display:flex;justify-content:space-between;align-items:center;padding:9px 0;border-bottom:1px solid #e7ebf3;font-size:12.5px;}
.due-item:last-child{border:none;}
.due-item small{color:#6b7280;}
.dash-row3{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
@media(max-width:1024px){ .dash-row1{grid-template-columns:1fr;} .dash-row2{grid-template-columns:1fr;} .dash-row3{grid-template-columns:1fr;} }
@media(max-width:640px){
  .stat-grid{gap:8px;} .stat-box{padding:11px;} .stat-box .value{font-size:14px;} .stat-icon-box{width:28px;height:28px;}
  .job-grid{gap:5px;} .job-pill-box{padding:7px 2px;} .job-pill-box .num{font-size:13px;} .job-pill-box .lbl{font-size:8px;}
  .chart-canvas-wrap{height:170px;} .period-btn{padding:5px 8px;font-size:9.5px;}
}
</style>

<div class="dash-wrap">
  <div class="dash-row1">
    <div class="stat-grid" id="statsGrid"></div>
    <div class="job-box">
      <h3><svg class="icon" style="width:16px;height:16px"><use href="#icon-tool"/></svg> Job Status</h3>
      <div class="job-grid" id="jobStatusRow"></div>
    </div>
  </div>

  <div class="dash-row2">
    <div class="chart-box">
      <div class="chart-box-head">
        <h3><svg class="icon" style="width:16px;height:16px"><use href="#icon-chart"/></svg> Overview</h3>
        <div class="period-btns">
          <button class="period-btn on" data-period="today">Today</button>
          <button class="period-btn" data-period="week">7 Days</button>
          <button class="period-btn" data-period="month">1 Month</button>
        </div>
      </div>
      <div class="chart-canvas-wrap"><canvas id="mainChart"></canvas></div>
    </div>
    <div class="chart-box">
      <h3 style="font-size:13.5px;font-weight:600;margin-bottom:12px;display:flex;align-items:center;gap:7px;color:#1a1f2b;">
        <svg class="icon" style="width:16px;height:16px"><use href="#icon-users"/></svg> Sales by Staff
      </h3>
      <div class="chart-canvas-wrap"><canvas id="staffChart"></canvas></div>
    </div>
  </div>

  <div class="product-box">
    <h3><svg class="icon" style="width:16px;height:16px"><use href="#icon-wallet"/></svg> Product Profit &amp; Revenue</h3>
    <div class="product-scroll">
      <table class="ptable">
        <thead><tr><th>Product</th><th>Qty Sold</th><th>Revenue</th><th>Profit</th></tr></thead>
        <tbody id="productBody"></tbody>
      </table>
    </div>
  </div>

  <div class="dash-row3">
    <div class="due-box">
      <h3><svg class="icon" style="width:16px;height:16px"><use href="#icon-alert"/></svg> Customer Due (কাস্টমারের কাছে বাকি)</h3>
      <div class="due-total" id="customerDueTotal">Total Due: ৳ 0</div>
      <div class="due-scroll" id="customerDueList"></div>
    </div>
    <div class="due-box">
      <h3><svg class="icon" style="width:16px;height:16px"><use href="#icon-truck"/></svg> Supplier Due (সাপ্লায়ারের কাছে বাকি)</h3>
      <div class="due-total" id="supplierDueTotal">Total Due: ৳ 0</div>
      <div class="due-scroll" id="supplierDueList"></div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
const API='api.php'; const CURRENCY='<?php echo $currency; ?>';
function fmt(n){ return CURRENCY+' '+Number(n).toLocaleString(); }
let currentPeriod='today';

async function apiFetch(url){
  const res = await fetch(url, {cache:'no-store'});
  return res.json();
}

async function loadDashboard(){
  const d = await apiFetch(`${API}?module=dashboard&action=summary`);
  if(checkAuth(d)) return;
  if(!d.success) return;

  const cards=[
    {icon:'icon-download', bg:'#eef4ff', fg:'#3b6ef5', label:'Total Purchase (Paid)', value:fmt(d.totalPurchase)},
    {icon:'icon-wallet', bg:'#eafbf0', fg:'#16a34a', label:'Total Sale (Paid)', value:fmt(d.totalSale)},
    {icon:'icon-exchange', bg:'#fef2f2', fg:'#dc2626', label:'Total Expense', value:fmt(d.totalExpense)},
    {icon:'icon-chart', bg:'#fffaeb', fg:'#d97706', label:'Net Profit', value:fmt(d.profit)},
  ];
  document.getElementById('statsGrid').innerHTML = cards.map(c=>`
    <div class="stat-box">
      <div><div class="label">${c.label}</div><div class="value">${c.value}</div></div>
      <div class="stat-icon-box" style="background:${c.bg};color:${c.fg};">
        <svg class="icon" style="width:16px;height:16px"><use href="#${c.icon}"/></svg>
      </div>
    </div>`).join('');
  gsap.fromTo('.stat-box',{opacity:0,y:8},{opacity:1,y:0,duration:.35,stagger:.05});

  const statuses=['received','diagnosing','repairing','ready','delivered'];
  document.getElementById('jobStatusRow').innerHTML = statuses.map(s=>`
    <div class="job-pill-box"><span class="num">${(d.jobStats&&d.jobStats[s])||0}</span><span class="lbl">${s}</span></div>`).join('');

  document.getElementById('customerDueTotal').innerText = 'Total Due: ' + fmt(d.totalCustomerDue);
  document.getElementById('supplierDueTotal').innerText = 'Total Due: ' + fmt(d.totalSupplierDue);

  loadChart(currentPeriod);
  loadStaffChart();
  loadProductProfit();
  loadCustomerDueList();
  loadSupplierDueList();
}

let chartInstance;
async function loadChart(period){
  const d = await apiFetch(`${API}?module=dashboard&action=chart&period=${period}`);
  if(!d.success) return;
  const ctx = document.getElementById('mainChart').getContext('2d');
  if(chartInstance) chartInstance.destroy();
  chartInstance = new Chart(ctx,{type:'bar',data:{labels:d.labels,datasets:[
    {label:'Sale',data:d.sale,backgroundColor:'#16a34a',borderRadius:5},
    {label:'Purchase',data:d.purchase,backgroundColor:'#3b6ef5',borderRadius:5},
    {label:'Expense',data:d.expense,backgroundColor:'#dc2626',borderRadius:5}]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom',labels:{boxWidth:9,font:{size:11}}}},
    scales:{y:{beginAtZero:true,ticks:{font:{size:10}}},x:{ticks:{font:{size:10}}}}}});
}
document.querySelectorAll('.period-btn').forEach(btn=>{
  btn.addEventListener('click', ()=>{
    document.querySelectorAll('.period-btn').forEach(b=>b.classList.remove('on'));
    btn.classList.add('on');
    currentPeriod = btn.dataset.period;
    loadChart(currentPeriod);
  });
});

let staffChartInstance;
async function loadStaffChart(){
  const d = await apiFetch(`${API}?module=dashboard&action=salesbyuser`);
  if(!d.success) return;
  const canvas = document.getElementById('staffChart');
  const ctx = canvas.getContext('2d');
  if(staffChartInstance) staffChartInstance.destroy();
  if(!d.data || d.data.length===0){ ctx.clearRect(0,0,canvas.width,canvas.height); return; }
  const colors = ['#3b6ef5','#16a34a','#d97706','#9333ea','#dc2626','#0ea5e9'];
  staffChartInstance = new Chart(ctx,{type:'doughnut',
    data:{labels:d.data.map(r=>r.created_by), datasets:[{data:d.data.map(r=>Number(r.total)),backgroundColor:colors}]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom',labels:{boxWidth:9,font:{size:11}}}}}});
}

async function loadProductProfit(){
  const d = await apiFetch(`${API}?module=dashboard&action=productprofit`);
  if(!d.success) return;
  const body = document.getElementById('productBody');
  if(!d.data || d.data.length===0){ body.innerHTML=`<tr><td colspan="4" class="pempty">No sales data yet</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr><td>${r.item_name}</td><td>${r.qty}</td><td>${fmt(r.revenue)}</td>
    <td class="${r.profit>=0?'profit-pos':'profit-neg'}">${fmt(r.profit)}</td></tr>`).join('');
}

async function loadCustomerDueList(){
  const d = await apiFetch(`${API}?module=dashboard&action=customerduelist`);
  if(!d.success) return;
  const list = document.getElementById('customerDueList');
  if(!d.data || d.data.length===0){ list.innerHTML = `<div class="pempty">No pending customer dues</div>`; return; }
  list.innerHTML = d.data.map(r=>`
    <div class="due-item">
      <span>${r.customer_name||'Unknown'}<br><small>${r.item_name} • ${r.date}</small></span>
      <span style="color:#dc2626;font-weight:700;">${fmt(r.due_amount)}</span>
    </div>`).join('');
}

async function loadSupplierDueList(){
  const d = await apiFetch(`${API}?module=dashboard&action=supplierduelist`);
  if(!d.success) return;
  const list = document.getElementById('supplierDueList');
  if(!d.data || d.data.length===0){ list.innerHTML = `<div class="pempty">No pending supplier dues</div>`; return; }
  list.innerHTML = d.data.map(r=>`
    <div class="due-item">
      <span>${r.name}<br><small>${r.phone||'-'}</small></span>
      <span style="color:#dc2626;font-weight:700;">${fmt(r.due_amount)}</span>
    </div>`).join('');
}

loadDashboard();
</script>
</body>
</html>