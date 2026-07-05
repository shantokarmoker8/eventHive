<?php
$pageTitle = "Suppliers";
$pageSub = "Manage supplier records and payments";
require_once __DIR__ . '/includes/header.php';
requireRole(['admin','cashier']);
require_once __DIR__ . '/includes/sidebar.php';
?>
<div class="panel">
  <div class="section-head">
    <h2 style="margin:0;"><svg class="icon"><use href="#icon-truck"/></svg> Suppliers</h2>
    <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search..." oninput="filterTable('supBody', this.value)"></div>
    <button class="btn" onclick="openSupplierModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Supplier</button>
  </div>
  <div class="table-wrap"><table>
    <thead><tr><th>Name</th><th>Phone</th><th>Address</th><th>Due Amount</th><th>Action</th></tr></thead>
    <tbody id="supBody"></tbody>
  </table></div>
</div>

<div class="modal-bg" id="supplierModalBg">
  <div class="modal">
    <h3 id="supplierModalTitle">Add Supplier</h3>
    <form id="supplierForm">
      <input type="hidden" id="supplierId">
      <div class="field"><label>Supplier Name</label><input type="text" id="supplierName" required></div>
      <div class="field"><label>Phone</label><input type="text" id="supplierPhone"></div>
      <div class="field"><label>Address (optional)</label><textarea id="supplierAddress" rows="2"></textarea></div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('supplierModalBg')">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

<div class="modal-bg" id="payDueModalBg">
  <div class="modal">
    <h3>Pay Supplier Due</h3>
    <form id="payDueForm">
      <input type="hidden" id="payDueSupplierId">
      <p id="payDueInfo" style="color:var(--gray);font-size:13px;margin-bottom:14px;"></p>
      <div class="field"><label>Payment Amount</label><input type="number" step="0.01" id="payDueAmount" required></div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('payDueModalBg')">Cancel</button>
        <button type="submit" class="btn green">Confirm Payment</button>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
const API='api.php'; const CURRENCY='<?php echo $currency; ?>'; const ROLE='<?php echo $role; ?>';
function fmt(n){ return CURRENCY+' '+Number(n).toLocaleString(); }
async function loadSuppliers(){
  const res = await fetch(`${API}?module=supplier&action=list`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('supBody');
  if(!d.success || d.data.length===0){ body.innerHTML=`<tr><td colspan="5" class="empty">No suppliers found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td>${r.name}</td><td>${r.phone||'-'}</td><td>${r.address||'-'}</td>
      <td>${r.due_amount>0?`<span class="due-text">${fmt(r.due_amount)}</span>`:`<span class="paid-text">${fmt(0)}</span>`}</td>
      <td class="action-btns">
        ${r.due_amount>0?`<button class="icon-btn pay" title="Pay Due" onclick='openPayDueModal(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-cash"/></svg></button>`:''}
        <button class="icon-btn" onclick='editSupplier(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-edit"/></svg></button>
        ${ROLE==='admin'?`<button class="icon-btn del" onclick="deleteSupplier(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>`:''}
      </td>
    </tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}
function openSupplierModal(data=null){
  if(data){
    document.getElementById('supplierModalTitle').innerText='Update Supplier';
    document.getElementById('supplierId').value=data.id;
    document.getElementById('supplierName').value=data.name;
    document.getElementById('supplierPhone').value=data.phone||'';
    document.getElementById('supplierAddress').value=data.address||'';
  } else {
    document.getElementById('supplierModalTitle').innerText='Add Supplier';
    document.getElementById('supplierForm').reset();
    document.getElementById('supplierId').value='';
  }
  openModal('supplierModalBg');
}
function editSupplier(d){ openSupplierModal(d); }
function deleteSupplier(id){
  confirmDelete(async ()=>{
    const fd=new FormData(); fd.append('id',id);
    const res = await fetch(`${API}?module=supplier&action=delete`,{method:'POST',body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadSuppliers(); } else toast(d.message,'error');
  });
}
document.getElementById('supplierForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const id = document.getElementById('supplierId').value;
  const fd = new FormData();
  fd.append('name', document.getElementById('supplierName').value);
  fd.append('phone', document.getElementById('supplierPhone').value);
  fd.append('address', document.getElementById('supplierAddress').value);
  let url = `${API}?module=supplier&action=add`;
  if(id){ fd.append('id',id); url=`${API}?module=supplier&action=update`; }
  const res = await fetch(url,{method:'POST',body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('supplierModalBg'); loadSuppliers(); } else toast(d.message,'error');
});

function openPayDueModal(data){
  document.getElementById('payDueSupplierId').value = data.id;
  document.getElementById('payDueInfo').innerText = `${data.name} — Current Due: ${fmt(data.due_amount)}`;
  document.getElementById('payDueAmount').value = data.due_amount;
  document.getElementById('payDueAmount').max = data.due_amount;
  openModal('payDueModalBg');
}
document.getElementById('payDueForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const fd = new FormData();
  fd.append('id', document.getElementById('payDueSupplierId').value);
  fd.append('amount', document.getElementById('payDueAmount').value);
  const res = await fetch(`${API}?module=supplier&action=paydue`,{method:'POST',body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('payDueModalBg'); loadSuppliers(); } else toast(d.message,'error');
});
loadSuppliers();
</script>
</body>
</html>