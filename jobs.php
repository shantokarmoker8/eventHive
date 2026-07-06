<?php
$pageTitle = "Service Jobs";
$pageSub = "Track repair jobs";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>
<style>
.job-customer-row{display:flex;gap:8px;align-items:flex-end;}
.job-customer-row .field{flex:1;margin-bottom:0;}
.quick-add-btn{width:40px;height:40px;border-radius:10px;border:1.5px solid #e7ebf3;background:#eef4ff;color:#3b6ef5;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.quick-add-btn:hover{background:#3b6ef5;color:#fff;}
.parts-select-btn{width:100%;padding:10px 12px;border:1.5px dashed #dbe8ff;border-radius:10px;background:#eef4ff;color:#3b6ef5;cursor:pointer;font-size:13px;font-weight:600;display:flex;align-items:center;justify-content:center;gap:7px;}
.parts-select-btn:hover{background:#dbe8ff;}
.parts-chip-list{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;}
.parts-chip{display:flex;align-items:center;gap:8px;background:#fff;border:1px solid #e7ebf3;border-radius:10px;padding:6px 8px 6px 12px;font-size:12.5px;}
.parts-chip .chip-info{display:flex;flex-direction:column;line-height:1.3;}
.parts-chip .chip-info b{font-size:12px;color:#1a1f2b;}
.parts-chip .chip-info small{color:#6b7280;font-size:10.5px;}
.parts-chip .qty-ctrl{display:flex;align-items:center;gap:5px;}
.parts-chip .qty-ctrl button{width:20px;height:20px;border-radius:6px;border:1px solid #e7ebf3;background:#fafbfd;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:13px;color:#4b5563;}
.parts-chip .remove-chip{width:20px;height:20px;border-radius:6px;background:#fef2f2;color:#dc2626;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0;}
.cost-summary{background:#fafbfd;border:1px solid #e7ebf3;border-radius:10px;padding:12px 14px;margin-top:6px;}
.cost-summary .row{display:flex;justify-content:space-between;font-size:12.5px;padding:4px 0;color:#4b5563;}
.cost-summary .row.total{font-weight:700;font-size:14px;color:#1a1f2b;border-top:1px solid #e7ebf3;margin-top:6px;padding-top:8px;}
.parts-pick-list{max-height:280px;overflow-y:auto;border:1px solid #e7ebf3;border-radius:10px;}
.parts-pick-item{display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border-bottom:1px solid #e7ebf3;cursor:pointer;transition:.15s;}
.parts-pick-item:last-child{border-bottom:none;}
.parts-pick-item:hover{background:#eef4ff;}
.parts-pick-item .pi-info b{font-size:12.5px;color:#1a1f2b;display:block;}
.parts-pick-item .pi-info small{font-size:11px;color:#6b7280;}
.parts-pick-item .pi-price{font-size:12.5px;font-weight:600;color:#3b6ef5;}
.parts-pick-search{margin-bottom:10px;}
.problem-cell{white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:150px;cursor:pointer;}
</style>

<div class="panel">
  <div class="section-head">
    <h2 style="margin:0;"><svg class="icon"><use href="#icon-tool"/></svg> Repair / Service Jobs</h2>
    <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search device, IMEI, customer or phone..." oninput="filterTable('jobsBody', this.value)"></div>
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
    <thead><tr><th>Customer</th><th>Device</th><th>IMEI</th><th>Problem</th><th>Status</th><th>Total Cost</th><th>Paid</th><th>Due</th><th>Technician</th><th>Action</th></tr></thead>
    <tbody id="jobsBody"></tbody>
  </table></div>
</div>

<div class="modal-bg" id="jobModalBg">
  <div class="modal" style="max-width:480px;">
    <h3 id="jobModalTitle">New Service Job</h3>
    <form id="jobForm">
      <input type="hidden" id="jobId">
      <div class="field">
        <label>Customer</label>
        <div class="job-customer-row">
          <div class="field"><select id="jobCustomer" required></select></div>
          <button type="button" class="quick-add-btn" onclick="openQuickCustomerModal()" title="Add New Customer">
            <svg class="icon" style="width:18px;height:18px"><use href="#icon-plus"/></svg>
          </button>
        </div>
      </div>
      <div class="field-row">
        <div class="field"><label>Device Model</label><input type="text" id="jobDevice" required></div>
        <div class="field"><label>IMEI</label><input type="text" id="jobImei"></div>
      </div>
      <div class="field"><label>Problem Description</label><textarea id="jobProblem" rows="2" required></textarea></div>

      <div class="field">
        <label>Parts Used</label>
        <button type="button" class="parts-select-btn" onclick="openPartsPickModal()">
          <svg class="icon" style="width:15px;height:15px"><use href="#icon-cpu"/></svg> Select Parts From Stock
        </button>
        <div class="parts-chip-list" id="partsChipList"></div>
      </div>

      <div class="field-row">
        <div class="field"><label>Service Charge</label><input type="number" step="0.01" id="jobLabor" value="0" oninput="renderCostSummary()"></div>
        <div class="field"><label>Discount</label><input type="number" step="0.01" id="jobDiscount" value="0" oninput="renderCostSummary()"></div>
      </div>

      <div class="cost-summary">
        <div class="row"><span>Parts Cost</span><span id="sumParts">৳ 0</span></div>
        <div class="row"><span>Service Charge</span><span id="sumLabor">৳ 0</span></div>
        <div class="row"><span>Discount</span><span id="sumDiscount">- ৳ 0</span></div>
        <div class="row total"><span>Total Payable</span><span id="sumTotal">৳ 0</span></div>
      </div>

      <div class="field-row" id="jobStatusField" style="display:none;margin-top:14px;">
        <div class="field"><label>Status</label>
          <select id="jobStatus">
            <option value="received">Received</option><option value="diagnosing">Diagnosing</option>
            <option value="repairing">Repairing</option><option value="ready">Ready</option><option value="delivered">Delivered</option>
          </select>
        </div>
        <div class="field"><label>Warranty (Days)</label><input type="number" id="jobWarranty" value="0"></div>
      </div>

      <div class="field">
        <label>Technician</label>
        <select id="jobTechnician"><option value="">-- Not assigned --</option></select>
      </div>

      <p style="color:var(--gray);font-size:11.5px;margin-top:4px;">Note: Creating a job does not record any payment. Use the Pay button in the job list to record payments once the customer pays.</p>

      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('jobModalBg')">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

<div class="modal-bg" id="quickCustomerModalBg">
  <div class="modal">
    <h3>Add New Customer</h3>
    <form id="quickCustomerForm">
      <div class="field"><label>Full Name</label><input type="text" id="qcName" required></div>
      <div class="field"><label>Phone</label><input type="text" id="qcPhone" required></div>
      <div class="field"><label>Email (optional)</label><input type="email" id="qcEmail"></div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('quickCustomerModalBg')">Cancel</button>
        <button type="submit" class="btn">Add Customer</button>
      </div>
    </form>
  </div>
</div>

<div class="modal-bg" id="partsPickModalBg">
  <div class="modal">
    <h3>Select Parts</h3>
    <div class="field parts-pick-search"><input type="text" placeholder="Search parts..." oninput="filterPartsPickList(this.value)"></div>
    <div class="parts-pick-list" id="partsPickList"></div>
    <div class="modal-actions"><button type="button" class="btn" onclick="closeModal('partsPickModalBg')" style="flex:1;">Done</button></div>
  </div>
</div>

<div class="modal-bg" id="payJobModalBg">
  <div class="modal">
    <h3>Record Payment</h3>
    <form id="payJobForm">
      <input type="hidden" id="payJobId">
      <p id="payJobInfo" style="color:var(--gray);font-size:13px;margin-bottom:14px;"></p>
      <div class="field"><label>Payment Amount</label><input type="number" step="0.01" id="payJobAmount" required></div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('payJobModalBg')">Cancel</button>
        <button type="submit" class="btn green">Confirm Payment</button>
      </div>
    </form>
  </div>
</div>

<div id="invoicePrintArea" style="display:none;"></div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
const API='api.php'; const ROLE='<?php echo $role; ?>'; const CURRENCY='<?php echo $currency; ?>';
function fmt(n){ return CURRENCY+' '+Number(n).toLocaleString(); }
let currentJobFilter='all';
let customersCache=[];
let partsStockCache=[];
let techniciansCache=[];
let selectedParts=[];

function safeParseParts(raw){
  if(!raw) return [];
  try{ const p = JSON.parse(raw); return Array.isArray(p) ? p : []; } catch(e){ return []; }
}
function showFullProblem(text){
  Swal.fire({title:'Job Details', html: text.replace(/\n/g,'<br>'), icon:'info', confirmButtonText:'Close'});
}

async function loadJobs(){
  try{
    const res = await fetch(`${API}?module=job&action=list&status=${currentJobFilter}`);
    const d = await res.json();
    if(checkAuth(d)) return;
    const body = document.getElementById('jobsBody');
    if(!d.success || !d.data || d.data.length===0){ body.innerHTML = `<tr><td colspan="10" class="empty">No jobs found</td></tr>`; return; }
    body.innerHTML = d.data.map(r=>{
      const parts = safeParseParts(r.parts_used);
      const partsLabel = parts.length ? parts.map(p=>`${p.model} x${p.qty}`).join(', ') : 'None';
      const fullText = `Problem: ${r.problem_description||'-'}\nParts Used: ${partsLabel}\nDiscount: ${fmt(r.discount||0)}`;
      return `
      <tr>
        <td>${r.customer_name}<br><small style="color:var(--gray)">${r.customer_phone}</small></td>
        <td>${r.device_model}</td><td>${r.imei||'-'}</td>
        <td class="problem-cell" onclick="showFullProblem(\`${fullText.replace(/`/g,"'")}\`)" title="Click to see full details">${r.problem_description||'-'}</td>
        <td><span class="badge ${r.status}">${r.status}</span></td>
        <td><strong>${fmt(r.final_cost||0)}</strong></td>
        <td style="color:var(--green);font-weight:600;">${fmt(r.paid_amount||0)}</td>
        <td>${r.due_amount>0?`<span class="due-text">${fmt(r.due_amount)}</span>`:'<span class="paid-text">Paid</span>'}</td>
        <td>${r.technician||'-'}</td>
        <td class="action-btns">
          ${r.due_amount>0?`<button class="icon-btn pay" title="Record Payment" onclick='openPayJobModal(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-cash"/></svg></button>`:''}
          <button class="icon-btn print" title="Print" onclick='printJobInvoice(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-print"/></svg></button>
          <button class="icon-btn" onclick='editJob(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-edit"/></svg></button>
          ${ROLE==='admin'?`<button class="icon-btn del" onclick="deleteJob(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>`:''}
        </td>
      </tr>`;
    }).join('');
    gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
  } catch(err){
    console.error('loadJobs error:', err);
    document.getElementById('jobsBody').innerHTML = `<tr><td colspan="10" class="empty">Failed to load jobs</td></tr>`;
  }
}
document.querySelectorAll('[data-jobfilter]').forEach(tab=>{
  tab.addEventListener('click', ()=>{
    document.querySelectorAll('[data-jobfilter]').forEach(t=>t.classList.remove('active'));
    tab.classList.add('active'); currentJobFilter=tab.dataset.jobfilter; loadJobs();
  });
});

async function loadCustomersForSelect(selectId=null){
  const res = await fetch(`${API}?module=customer&action=list`);
  const d = await res.json();
  if(d.success) customersCache = d.data;
  document.getElementById('jobCustomer').innerHTML = customersCache.map(c=>`<option value="${c.id}">${c.name} (${c.phone})</option>`).join('');
  if(selectId) document.getElementById('jobCustomer').value = selectId;
}
function openQuickCustomerModal(){
  document.getElementById('quickCustomerForm').reset();
  openModal('quickCustomerModalBg');
}
document.getElementById('quickCustomerForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const fd = new FormData();
  fd.append('name', document.getElementById('qcName').value);
  fd.append('phone', document.getElementById('qcPhone').value);
  fd.append('email', document.getElementById('qcEmail').value);
  const res = await fetch(`${API}?module=customer&action=add`, {method:'POST', body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){
    toast(d.message);
    closeModal('quickCustomerModalBg');
    await loadCustomersForSelect(d.id);
  } else toast(d.message,'error');
});

async function loadTechnicians(selectedName=''){
  try{
    const res = await fetch(`${API}?module=technician&action=list`);
    const d = await res.json();
    if(d.success) techniciansCache = d.data;
  } catch(err){ techniciansCache = []; }
  const sel = document.getElementById('jobTechnician');
  let options = '<option value="">-- Not assigned --</option>';
  options += techniciansCache.map(t=>`<option value="${t.full_name}">${t.full_name}</option>`).join('');
  sel.innerHTML = options;
  if(selectedName){
    const exists = techniciansCache.some(t=>t.full_name === selectedName);
    if(!exists) sel.innerHTML += `<option value="${selectedName}">${selectedName} (former staff)</option>`;
    sel.value = selectedName;
  }
}

async function loadPartsStock(){
  const res = await fetch(`${API}?module=parts&action=list`);
  const d = await res.json();
  if(d.success) partsStockCache = d.data;
}
function openPartsPickModal(){ renderPartsPickList(partsStockCache); openModal('partsPickModalBg'); }
function renderPartsPickList(list){
  const container = document.getElementById('partsPickList');
  if(!list || list.length===0){ container.innerHTML = `<div class="empty">No parts in stock</div>`; return; }
  container.innerHTML = list.map(p=>{
    const already = selectedParts.find(sp=>sp.id==p.id);
    return `
    <div class="parts-pick-item" onclick="addPartToSelection(${p.id})">
      <div class="pi-info"><b>${p.model}</b><small>${(p.category_name||'Uncategorized')} • Stock: ${p.quantity}${already ? ' • Selected: '+already.qty : ''}</small></div>
      <div class="pi-price">${fmt(p.sale_price)}</div>
    </div>`;
  }).join('');
}
function filterPartsPickList(query){
  query = query.toLowerCase();
  const filtered = partsStockCache.filter(p => p.model.toLowerCase().includes(query));
  renderPartsPickList(filtered);
}
function addPartToSelection(partId){
  const part = partsStockCache.find(p=>p.id==partId);
  if(!part) return;
  const existing = selectedParts.find(sp=>sp.id==partId);
  if(existing){
    if(existing.qty >= part.quantity){ toast('No more stock available for this part','error'); return; }
    existing.qty += 1;
  } else {
    if(part.quantity < 1){ toast('This part is out of stock','error'); return; }
    selectedParts.push({id:part.id, model:part.model, qty:1, unit_cost:parseFloat(part.sale_price)});
  }
  renderPartsChips();
  renderPartsPickList(partsStockCache);
}
function changePartQty(partId, delta){
  const sp = selectedParts.find(p=>p.id==partId);
  if(!sp) return;
  const stockItem = partsStockCache.find(p=>p.id==partId);
  const maxQty = stockItem ? stockItem.quantity : sp.qty;
  sp.qty += delta;
  if(sp.qty > maxQty){ sp.qty = maxQty; toast('No more stock available','error'); }
  if(sp.qty <= 0){ selectedParts = selectedParts.filter(p=>p.id!=partId); }
  renderPartsChips();
}
function removePart(partId){
  selectedParts = selectedParts.filter(p=>p.id!=partId);
  renderPartsChips();
}
function renderPartsChips(){
  const container = document.getElementById('partsChipList');
  if(selectedParts.length===0){ container.innerHTML=''; renderCostSummary(); return; }
  container.innerHTML = selectedParts.map(p=>`
    <div class="parts-chip">
      <div class="chip-info"><b>${p.model}</b><small>${fmt(p.unit_cost)} x ${p.qty} = ${fmt(p.unit_cost*p.qty)}</small></div>
      <div class="qty-ctrl">
        <button type="button" onclick="changePartQty(${p.id},-1)">−</button>
        <span style="font-size:12px;min-width:16px;text-align:center;">${p.qty}</span>
        <button type="button" onclick="changePartQty(${p.id},1)">+</button>
      </div>
      <button type="button" class="remove-chip" onclick="removePart(${p.id})">×</button>
    </div>`).join('');
  renderCostSummary();
}
function renderCostSummary(){
  const partsCost = selectedParts.reduce((sum,p)=>sum+(p.unit_cost*p.qty),0);
  const laborInput = document.getElementById('jobLabor');
  const laborCost = laborInput ? (parseFloat(laborInput.value)||0) : 0;
  const discountInput = document.getElementById('jobDiscount');
  const discount = discountInput ? (parseFloat(discountInput.value)||0) : 0;
  let total = partsCost + laborCost - discount;
  if(total < 0) total = 0;
  document.getElementById('sumParts').innerText = fmt(partsCost);
  document.getElementById('sumLabor').innerText = fmt(laborCost);
  document.getElementById('sumDiscount').innerText = '- ' + fmt(discount);
  document.getElementById('sumTotal').innerText = fmt(total);
}

async function openJobModal(data=null){
  await loadPartsStock();
  await loadCustomersForSelect();
  selectedParts = [];

  if(data){
    document.getElementById('jobModalTitle').innerText='Update Service Job';
    document.getElementById('jobId').value=data.id;
    document.getElementById('jobCustomer').value=data.customer_id;
    document.getElementById('jobCustomer').disabled=true;
    document.getElementById('jobDevice').value=data.device_model;
    document.getElementById('jobImei').value=data.imei||'';
    document.getElementById('jobProblem').value=data.problem_description||'';
    document.getElementById('jobLabor').value=data.labor_cost||0;
    document.getElementById('jobDiscount').value=data.discount||0;
    document.getElementById('jobStatus').value=data.status;
    document.getElementById('jobWarranty').value=data.warranty_days;
    document.getElementById('jobStatusField').style.display='grid';
    await loadTechnicians(data.technician || '');
    const existingParts = safeParseParts(data.parts_used);
    selectedParts = existingParts.map(p=>({id:p.id, model:p.model, qty:p.qty, unit_cost:p.unit_cost}));
  } else {
    document.getElementById('jobModalTitle').innerText='New Service Job';
    document.getElementById('jobForm').reset();
    document.getElementById('jobId').value='';
    document.getElementById('jobCustomer').disabled=false;
    document.getElementById('jobLabor').value=0;
    document.getElementById('jobDiscount').value=0;
    document.getElementById('jobStatusField').style.display='none';
    await loadTechnicians('');
  }
  renderPartsChips();
  openModal('jobModalBg');
}
function editJob(d){ openJobModal(d); }
function deleteJob(id){
  confirmDelete(async ()=>{
    const fd=new FormData(); fd.append('id',id);
    const res = await fetch(`${API}?module=job&action=delete`,{method:'POST',body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadJobs(); } else toast(d.message,'error');
  });
}
document.getElementById('jobForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const id = document.getElementById('jobId').value;
  const fd = new FormData();
  fd.append('device_model', document.getElementById('jobDevice').value);
  fd.append('imei', document.getElementById('jobImei').value);
  fd.append('problem_description', document.getElementById('jobProblem').value);
  fd.append('labor_cost', document.getElementById('jobLabor').value || 0);
  fd.append('discount', document.getElementById('jobDiscount').value || 0);
  fd.append('technician', document.getElementById('jobTechnician').value);
  fd.append('parts_json', JSON.stringify(selectedParts.map(p=>({id:p.id, qty:p.qty}))));

  let url;
  if(id){
    fd.append('id', id);
    fd.append('status', document.getElementById('jobStatus').value);
    fd.append('warranty_days', document.getElementById('jobWarranty').value || 0);
    url = `${API}?module=job&action=update`;
  } else {
    fd.append('customer_id', document.getElementById('jobCustomer').value);
    url = `${API}?module=job&action=add`;
  }
  const res = await fetch(url,{method:'POST',body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('jobModalBg'); loadJobs(); } else toast(d.message,'error');
});

function openPayJobModal(data){
  document.getElementById('payJobId').value = data.id;
  document.getElementById('payJobInfo').innerText = `${data.customer_name} — ${data.device_model} — Due: ${fmt(data.due_amount)}`;
  document.getElementById('payJobAmount').value = data.due_amount;
  document.getElementById('payJobAmount').max = data.due_amount;
  openModal('payJobModalBg');
}
document.getElementById('payJobForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const fd = new FormData();
  fd.append('id', document.getElementById('payJobId').value);
  fd.append('amount', document.getElementById('payJobAmount').value);
  const res = await fetch(`${API}?module=job&action=pay`,{method:'POST',body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('payJobModalBg'); loadJobs(); } else toast(d.message,'error');
});

function printJobInvoice(job){
  const parts = safeParseParts(job.parts_used);
  const partsRows = parts.map(p=>`<tr><td style="padding:6px 0;">${p.model} x${p.qty}</td><td style="text-align:right;">${fmt(p.unit_cost*p.qty)}</td></tr>`).join('');
  const html = `
    <div style="width:100%;max-width:600px;margin:0 auto;font-family:'Poppins',sans-serif;padding:30px;">
      <div style="border-bottom:2px solid #3b6ef5;padding-bottom:14px;margin-bottom:18px;">
        <div style="font-size:20px;font-weight:700;color:#3b6ef5;">Service Job Invoice</div>
        <div style="font-size:12.5px;color:#6b7280;">Job #${job.id} • ${job.status}</div>
      </div>
      <div style="margin-bottom:16px;">
        <div><strong>Customer:</strong> ${job.customer_name} (${job.customer_phone})</div>
        <div><strong>Device:</strong> ${job.device_model} ${job.imei?'('+job.imei+')':''}</div>
        <div><strong>Problem:</strong> ${job.problem_description||'-'}</div>
      </div>
      <table style="width:100%;border-collapse:collapse;margin-bottom:14px;">
        ${partsRows}
        <tr><td style="padding:6px 0;">Service Charge</td><td style="text-align:right;">${fmt(job.labor_cost)}</td></tr>
        <tr><td style="padding:6px 0;">Discount</td><td style="text-align:right;">- ${fmt(job.discount)}</td></tr>
      </table>
      <div style="border-top:2px solid #1a1f2b;padding-top:10px;">
        <div style="display:flex;justify-content:space-between;font-weight:700;font-size:15px;"><span>Total</span><span>${fmt(job.final_cost)}</span></div>
        <div style="display:flex;justify-content:space-between;color:#16a34a;"><span>Paid</span><span>${fmt(job.paid_amount)}</span></div>
        <div style="display:flex;justify-content:space-between;color:#dc2626;"><span>Due</span><span>${fmt(job.due_amount)}</span></div>
      </div>
      <div style="margin-top:30px;text-align:center;color:#6b7280;font-size:12px;">Thank you for your business!</div>
    </div>`;
  document.getElementById('invoicePrintArea').innerHTML = html;
  setTimeout(()=>window.print(), 200);
}

loadJobs();
</script>
</body>
</html>