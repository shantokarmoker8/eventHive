<?php
$pageTitle = "Dashboard";
$pageSub = "Overview of your workshop";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>
<div class="dash-top">
  <div class="stat-grid-2x2" id="statsGrid"></div>
  <div class="panel job-panel">
    <h2><svg class="icon"><use href="#icon-tool"/></svg> Job Status</h2>
    <div class="job-status-row" id="jobStatusRow"></div>
  </div>
</div>

<div class="dash-charts">
  <div class="panel chart-panel">
    <div class="chart-head">
      <h2 style="margin:0;"><svg class="icon"><use href="#icon-chart"/></svg> Overview</h2>
      <div class="period-toggle">
        <button data-period="today" class="active">Today</button>
        <button data-period="week">7 Days</button>
        <button data-period="month">1 Month</button>
      </div>
    </div>
    <div class="chart-wrap"><canvas id="mainChart"></canvas></div>
  </div>
  <div class="panel chart-panel">
    <h2><svg class="icon"><use href="#icon-users"/></svg> Sales by Staff</h2>
    <div class="chart-wrap"><canvas id="staffChart"></canvas></div>
  </div>
</div>

<div class="panel product-panel">
  <h2><svg class="icon"><use href="#icon-wallet"/></svg> Product Profit &amp; Revenue</h2>
  <div class="table-wrap product-table-wrap"><table>
    <thead><tr><th>Product</th><th>Qty Sold</th><th>Revenue</th><th>Profit</th></tr></thead>
    <tbody id="productBody"></tbody>
  </table></div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
const API='api.php'; const CURRENCY='<?php echo $currency; ?>';
function fmt(n){ return CURRENCY+' '+Number(n).toLocaleString(); }
let currentPeriod='today';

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
  gsap.fromTo('.stat-card',{opacity:0,y:10},{opacity:1,y:0,duration:.4,stagger:.06});

  const statuses=['received','diagnosing','repairing','ready','delivered'];
  document.getElementById('jobStatusRow').innerHTML = statuses.map(s=>`<div class="job-pill"><span>${(d.jobStats&&d.jobStats[s])||0}</span><small>${s}</small></div>`).join('');

  loadChart(currentPeriod);
  loadStaffChart();
  loadProductProfit();
}

let chartInstance;
async function loadChart(period){
  const res = await fetch(`${API}?module=dashboard&action=chart&period=${period}`);
  const d = await res.json();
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
document.querySelectorAll('.period-toggle button').forEach(btn=>{
  btn.addEventListener('click', ()=>{
    document.querySelectorAll('.period-toggle button').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    currentPeriod = btn.dataset.period;
    loadChart(currentPeriod);
  });
});

let staffChartInstance;
async function loadStaffChart(){
  const res = await fetch(`${API}?module=dashboard&action=salesbyuser`);
  const d = await res.json();
  if(!d.success) return;
  const canvas = document.getElementById('staffChart');
  const ctx = canvas.getContext('2d');
  if(staffChartInstance) staffChartInstance.destroy();
  if(!d.data || d.data.length===0){ ctx.clearRect(0,0,canvas.width,canvas.height); return; }
  const colors = ['#3b6ef5','#16a34a','#d97706','#9333ea','#dc2626','#0ea5e9'];
  staffChartInstance = new Chart(ctx,{type:'doughnut',
    data:{labels:d.data.map(r=>r.created_by_name), datasets:[{data:d.data.map(r=>Number(r.total)),backgroundColor:colors}]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom',labels:{boxWidth:9,font:{size:11}}}}}});
}

async function loadProductProfit(){
  const res = await fetch(`${API}?module=dashboard&action=productprofit`);
  const d = await res.json();
  if(!d.success) return;
  const body = document.getElementById('productBody');
  if(!d.data || d.data.length===0){ body.innerHTML=`<tr><td colspan="4" class="empty">No sales data yet</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr><td>${r.item_name}</td><td>${r.qty}</td><td>${fmt(r.revenue)}</td>
    <td style="color:${r.profit>=0?'#16a34a':'#dc2626'};font-weight:600;">${fmt(r.profit)}</td></tr>`).join('');
}

loadDashboard();
</script>
</body>
</html>