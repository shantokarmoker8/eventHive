<?php
$pageTitle = "Reports";
$pageSub = "Business insights";
require_once __DIR__ . '/includes/header.php';
requireRole(['admin']);
require_once __DIR__ . '/includes/sidebar.php';
?>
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
  <button class="btn outline" onclick="exportCSV()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-download"/></svg> Export All Sales (CSV)</button>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
const API='api.php'; const CURRENCY='<?php echo $currency; ?>';
function fmt(n){ return CURRENCY+' '+Number(n).toLocaleString(); }

async function loadTopSelling(){
  const from = document.getElementById('reportFrom').value;
  const to = document.getElementById('reportTo').value;
  const res = await fetch(`${API}?module=reports&action=topselling&from=${from}&to=${to}`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('reportBody');
  if(!d.success || d.data.length===0){ body.innerHTML=`<tr><td colspan="3" class="empty">No sales data found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`<tr><td>${r.item_name}</td><td>${r.qty}</td><td>${fmt(r.total)}</td></tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}
async function exportCSV(){
  const res = await fetch(`${API}?module=sale&action=list`);
  const d = await res.json();
  if(!d.success || d.data.length===0){ toast('No data to export','error'); return; }
  const headers = Object.keys(d.data[0]);
  let csv = headers.join(',')+'\n';
  d.data.forEach(row=>{ csv += headers.map(h=>`"${(row[h]??'').toString().replace(/"/g,'""')}"`).join(',')+'\n'; });
  const blob = new Blob([csv],{type:'text/csv'});
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href=url; a.download=`sales_export_${new Date().toISOString().slice(0,10)}.csv`;
  a.click(); URL.revokeObjectURL(url);
  toast('CSV file downloaded');
}
</script>
</body>
</html>