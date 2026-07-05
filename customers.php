<?php
$pageTitle = "Customers";
$pageSub = "Manage customer records";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>
<div class="panel">
  <div class="section-head">
    <h2 style="margin:0;"><svg class="icon"><use href="#icon-users"/></svg> Customers</h2>
    <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search name or phone..." oninput="filterTable('custBody', this.value)"></div>
    <button class="btn" onclick="openCustomerModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Customer</button>
  </div>
  <div class="table-wrap"><table>
    <thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Address</th><th>Action</th></tr></thead>
    <tbody id="custBody"></tbody>
  </table></div>
</div>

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

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
const API='api.php'; const ROLE='<?php echo $role; ?>';
async function loadCustomers(){
  const res = await fetch(`${API}?module=customer&action=list`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('custBody');
  if(!d.success || d.data.length===0){ body.innerHTML=`<tr><td colspan="5" class="empty">No customers found</td></tr>`; return; }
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
function openCustomerModal(data=null){
  if(data){
    document.getElementById('customerModalTitle').innerText='Update Customer';
    document.getElementById('customerId').value=data.id;
    document.getElementById('customerName').value=data.name;
    document.getElementById('customerPhone').value=data.phone;
    document.getElementById('customerEmail').value=data.email||'';
    document.getElementById('customerAddress').value=data.address||'';
  } else {
    document.getElementById('customerModalTitle').innerText='Add Customer';
    document.getElementById('customerForm').reset();
    document.getElementById('customerId').value='';
  }
  openModal('customerModalBg');
}
function editCustomer(d){ openCustomerModal(d); }
function deleteCustomer(id){
  confirmDelete(async ()=>{
    const fd=new FormData(); fd.append('id',id);
    const res = await fetch(`${API}?module=customer&action=delete`,{method:'POST',body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadCustomers(); } else toast(d.message,'error');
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
  if(id){ fd.append('id',id); url=`${API}?module=customer&action=update`; }
  const res = await fetch(url,{method:'POST',body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('customerModalBg'); loadCustomers(); } else toast(d.message,'error');
});
loadCustomers();
</script>
</body>
</html>