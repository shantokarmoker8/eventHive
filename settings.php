<?php
$pageTitle = "Settings";
$pageSub = "Shop, staff, backup and system info";
require_once __DIR__ . '/includes/header.php';
requireRole(['admin']);
require_once __DIR__ . '/includes/sidebar.php';
?>
<style>
.settings-tabs{display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;border-bottom:1px solid var(--border);overflow-x:auto;}
.settings-tab{padding:10px 16px;border:none;background:transparent;cursor:pointer;font-size:13px;font-weight:600;color:var(--gray);border-bottom:2px solid transparent;display:flex;align-items:center;gap:7px;white-space:nowrap;}
.settings-tab.active{color:var(--blue);border-bottom-color:var(--blue);}
.settings-panel{display:none;}
.settings-panel.active{display:block;}
</style>

<div class="panel">
  <div class="settings-tabs">
    <button class="settings-tab active" data-t="shop">Shop Settings</button>
    <button class="settings-tab" data-t="staff">Staff Accounts</button>
    <button class="settings-tab" data-t="backup">Backup Database</button>
    <button class="settings-tab" data-t="developer">Developer Info</button>
  </div>

  <div class="settings-panel active" id="panel-shop">
    <h2 style="margin-bottom:16px;">Shop Settings</h2>
    <form id="shopForm">
      <div class="field"><label>Shop Name (shown on invoices)</label><input type="text" id="sName" required></div>
      <div class="field-row">
        <div class="field"><label>Shop Phone</label><input type="text" id="sPhone"></div>
        <div class="field"><label>Currency Symbol</label><input type="text" id="sCurrency" maxlength="5" required></div>
      </div>
      <div class="field"><label>Shop Address</label><textarea id="sAddress" rows="2"></textarea></div>
      <div class="field"><label>Default Print Type</label>
        <select id="sPrintType"><option value="a4">A4 Printer</option><option value="thermal">Thermal Printer</option></select>
      </div>
      <button type="submit" class="btn"><svg class="icon" style="width:14px;height:14px"><use href="#icon-check"/></svg> Save Settings</button>
    </form>
  </div>

  <div class="settings-panel" id="panel-staff">
    <div class="section-head">
      <h2 style="margin:0;">Staff Accounts</h2>
      <button class="btn" onclick="openStaffModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Staff</button>
    </div>
    <div class="table-wrap"><table>
      <thead><tr><th>Username</th><th>Full Name</th><th>Role</th><th>Action</th></tr></thead>
      <tbody id="staffBody"></tbody>
    </table></div>
  </div>

  <div class="settings-panel" id="panel-backup">
    <h2 style="margin-bottom:10px;">Backup Database</h2>
    <p style="color:var(--gray);font-size:13px;margin-bottom:16px;">Download a full SQL backup of all your data.</p>
    <a class="btn" href="backup.php" target="_blank"><svg class="icon" style="width:14px;height:14px"><use href="#icon-download"/></svg> Download Backup Now</a>
  </div>

  <div class="settings-panel" id="panel-developer">
    <h2 style="margin-bottom:16px;">Developer Information</h2>
    <p><strong>Application:</strong> Mobile Service POS</p>
    <p><strong>Version:</strong> 3.0.0</p>
    <p><strong>Built With:</strong> PHP, MySQL, JavaScript</p>
  </div>
</div>

<div class="modal-bg" id="staffModalBg">
  <div class="modal">
    <h3 id="staffModalTitle">Add Staff Account</h3>
    <form id="staffForm">
      <input type="hidden" id="staffId">
      <div class="field"><label>Username</label><input type="text" id="staffUsername" required></div>
      <div class="field"><label>Password <span id="staffPassHint" style="font-weight:400;"></span></label><input type="text" id="staffPassword"></div>
      <div class="field"><label>Full Name</label><input type="text" id="staffFullname" required></div>
      <div class="field"><label>Role</label>
        <select id="staffRole"><option value="cashier">Cashier</option><option value="technician">Technician</option><option value="admin">Admin</option></select>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('staffModalBg')">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
const API='api.php';
document.querySelectorAll('.settings-tab').forEach(tab=>{
  tab.addEventListener('click', ()=>{
    document.querySelectorAll('.settings-tab').forEach(t=>t.classList.remove('active'));
    tab.classList.add('active');
    document.querySelectorAll('.settings-panel').forEach(p=>p.classList.remove('active'));
    document.getElementById('panel-'+tab.dataset.t).classList.add('active');
  });
});

async function loadSettings(){
  const res = await fetch(`${API}?module=settings&action=get`);
  const d = await res.json();
  if(d.success){
    document.getElementById('sName').value = d.data.shop_name||'';
    document.getElementById('sPhone').value = d.data.shop_phone||'';
    document.getElementById('sCurrency').value = d.data.currency_symbol||'৳';
    document.getElementById('sAddress').value = d.data.shop_address||'';
    document.getElementById('sPrintType').value = d.data.print_type||'a4';
  }
}
document.getElementById('shopForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const fd = new FormData();
  fd.append('shop_name', document.getElementById('sName').value);
  fd.append('shop_phone', document.getElementById('sPhone').value);
  fd.append('currency_symbol', document.getElementById('sCurrency').value);
  fd.append('shop_address', document.getElementById('sAddress').value);
  fd.append('print_type', document.getElementById('sPrintType').value);
  const res = await fetch(`${API}?module=settings&action=update`,{method:'POST',body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success) toast(d.message); else toast(d.message,'error');
});

async function loadStaff(){
  const res = await fetch(`${API}?module=user&action=list`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('staffBody');
  if(!d.success || d.data.length===0){ body.innerHTML=`<tr><td colspan="4" class="empty">No staff accounts found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr><td>${r.username}</td><td>${r.full_name}</td><td><span class="badge ${r.role}">${r.role}</span></td>
    <td class="action-btns">
      <button class="icon-btn" onclick='editStaff(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-edit"/></svg></button>
      <button class="icon-btn del" onclick="deleteStaff(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>
    </td></tr>`).join('');
}
function openStaffModal(data=null){
  if(data){
    document.getElementById('staffModalTitle').innerText='Update Staff Account';
    document.getElementById('staffId').value=data.id;
    document.getElementById('staffUsername').value=data.username;
    document.getElementById('staffUsername').disabled=true;
    document.getElementById('staffFullname').value=data.full_name;
    document.getElementById('staffRole').value=data.role;
    document.getElementById('staffPassword').value='';
    document.getElementById('staffPassHint').innerText='(leave blank to keep unchanged)';
  } else {
    document.getElementById('staffModalTitle').innerText='Add Staff Account';
    document.getElementById('staffForm').reset();
    document.getElementById('staffId').value='';
    document.getElementById('staffUsername').disabled=false;
    document.getElementById('staffPassHint').innerText='';
  }
  openModal('staffModalBg');
}
function editStaff(d){ openStaffModal(d); }
function deleteStaff(id){
  confirmDelete(async ()=>{
    const fd=new FormData(); fd.append('id',id);
    const res = await fetch(`${API}?module=user&action=delete`,{method:'POST',body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadStaff(); } else toast(d.message,'error');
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
  if(id){ fd.append('id',id); url=`${API}?module=user&action=update`; }
  const res = await fetch(url,{method:'POST',body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('staffModalBg'); loadStaff(); } else toast(d.message,'error');
});
loadSettings(); loadStaff();
</script>
</body>
</html>