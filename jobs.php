<?php
$pageTitle = "Service Jobs";
$pageSub = "Track repair jobs";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>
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

<div class="modal-bg" id="jobModalBg">
  <div class="modal">
    <h3 id="jobModalTitle">New Service Job</h3>
    <form id="jobForm">
      <input type="hidden" id="jobId">
      <div class="field"><label>Customer</label><select id="jobCustomer" required></select></div>
      <div class="field-row">
        <div class="field"><label>Device Model</label><input type="text" id="jobDevice" required></div>
        <div class="field"><label>IMEI</label><input type="text" id="jobImei"></div>
      </div>
      <div class="field"><label>Problem Description</label><textarea id="jobProblem" rows="2" required></textarea></div>
      <div class="field" id="jobPartsField" style="display:none;"><label>Parts Used</label><input type="text" id="jobParts"></div>
      <div class="field-row">
        <div class="field"><label>Estimated Cost</label><input type="number" step="0.01" id="jobEstimate" required></div>
        <div class="field" id="jobFinalField" style="display:none;"><label>Final Cost</label><input type="number" step="0.01" id="jobFinal"></div>
      </div>
      <div class="field-row">
        <div class="field" id="jobStatusField" style="display:none;"><label>Status</label>
          <select id="jobStatus">
            <option value="received">Received</option><option value="diagnosing">Diagnosing</option>
            <option value="repairing">Repairing</option><option value="ready">Ready</option><option value="delivered">Delivered</option>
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
const API='api.php'; const ROLE='<?php echo $role; ?>'; const CURRENCY='<?php echo $currency; ?>';
function fmt(n){ return CURRENCY+' '+Number(n).toLocaleString(); }
let currentJobFilter='all'; let customersCache=[];

async function loadCustomersForSelect(){
  const res = await fetch(`${API}?module=customer&action=list`);
  const d = await res.json();
  if(d.success) customersCache = d.data;
  document.getElementById('jobCustomer').innerHTML = customersCache.map(c=>`<option value="${c.id}">${c.name} (${c.phone})</option>`).join('');
}

async function loadJobs(){
  const res = await fetch(`${API}?module=job&action=list&status=${currentJobFilter}`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('jobsBody');
  if(!d.success || d.data.length===0){ body.innerHTML=`<tr><td colspan="9" class="empty">No jobs found</td></tr>`; return; }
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
    tab.classList.add('active'); currentJobFilter=tab.dataset.jobfilter; loadJobs();
  });
});
async function openJobModal(data=null){
  await loadCustomersForSelect();
  if(data){
    document.getElementById('jobModalTitle').innerText='Update Service Job';
    document.getElementById('jobId').value=data.id;
    document.getElementById('jobCustomer').value=data.customer_id;
    document.getElementById('jobCustomer').disabled=true;
    document.getElementById('jobDevice').value=data.device_model;
    document.getElementById('jobImei').value=data.imei||'';
    document.getElementById('jobProblem').value=data.problem_description||'';
    document.getElementById('jobParts').value=data.parts_used||'';
    document.getElementById('jobEstimate').value=data.estimated_cost;
    document.getElementById('jobFinal').value=data.final_cost;
    document.getElementById('jobStatus').value=data.status;
    document.getElementById('jobWarranty').value=data.warranty_days;
    document.getElementById('jobTechnician').value=data.technician||'';
    ['jobPartsField','jobFinalField','jobStatusField','jobWarrantyField'].forEach(f=>document.getElementById(f).style.display='block');
  } else {
    document.getElementById('jobModalTitle').innerText='New Service Job';
    document.getElementById('jobForm').reset();
    document.getElementById('jobId').value='';
    document.getElementById('jobCustomer').disabled=false;
    ['jobPartsField','jobFinalField','jobStatusField','jobWarrantyField'].forEach(f=>document.getElementById(f).style.display='none');
  }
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
  fd.append('estimated_cost', document.getElementById('jobEstimate').value);
  fd.append('technician', document.getElementById('jobTechnician').value);
  let url;
  if(id){
    fd.append('id',id);
    fd.append('parts_used', document.getElementById('jobParts').value);
    fd.append('final_cost', document.getElementById('jobFinal').value||0);
    fd.append('status', document.getElementById('jobStatus').value);
    fd.append('warranty_days', document.getElementById('jobWarranty').value||0);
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
loadJobs();
</script>
</body>
</html>