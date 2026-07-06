<?php
$pageTitle = "Expenses";
$pageSub = "Business expense records";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>
<div class="panel">
  <div class="section-head">
    <h2 style="margin:0;"><svg class="icon"><use href="#icon-exchange"/></svg> Expense Records</h2>
    <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search..." oninput="filterTable('expBody', this.value)"></div>
    <button class="btn" onclick="openExpenseModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> New Expense</button>
  </div>
  <div class="table-wrap"><table>
    <thead><tr><th>Date</th><th>Description</th><th>Amount</th><th>Note</th><th>Action</th></tr></thead>
    <tbody id="expBody"></tbody>
  </table></div>
</div>

<div class="modal-bg" id="expenseModalBg">
  <div class="modal">
    <h3 id="expenseModalTitle">New Expense</h3>
    <form id="expenseForm">
      <input type="hidden" id="expId">
      <div class="field"><label>Description</label><input type="text" id="expName" placeholder="e.g. Shop rent, Staff salary, Electricity bill" required></div>
      <div class="field-row">
        <div class="field"><label>Amount</label><input type="number" step="0.01" id="expAmount" required></div>
        <div class="field"><label>Date</label><input type="date" id="expDate" required></div>
      </div>
      <div class="field"><label>Note (optional)</label><textarea id="expNote" rows="2"></textarea></div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('expenseModalBg')">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
const API='api.php'; const ROLE='<?php echo $role; ?>'; const CURRENCY='<?php echo $currency; ?>';
function fmt(n){ return CURRENCY+' '+Number(n).toLocaleString(); }

async function loadExpenses(){
  const res = await fetch(`${API}?module=expense&action=list`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('expBody');
  if(!d.success || d.data.length===0){ body.innerHTML=`<tr><td colspan="5" class="empty">No expense records found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td>${r.payment_date}</td><td>${r.party_name}</td><td>${fmt(r.amount)}</td><td>${r.note||'-'}</td>
      <td class="action-btns">
        <button class="icon-btn" onclick='editExpense(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-edit"/></svg></button>
        ${ROLE==='admin'?`<button class="icon-btn del" onclick="deleteExpense(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>`:''}
      </td>
    </tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}
function openExpenseModal(data=null){
  if(data){
    document.getElementById('expenseModalTitle').innerText='Update Expense';
    document.getElementById('expId').value=data.id;
    document.getElementById('expName').value=data.party_name;
    document.getElementById('expAmount').value=data.amount;
    document.getElementById('expDate').value=data.payment_date;
    document.getElementById('expNote').value=data.note||'';
  } else {
    document.getElementById('expenseModalTitle').innerText='New Expense';
    document.getElementById('expenseForm').reset();
    document.getElementById('expId').value='';
    document.getElementById('expDate').value = new Date().toISOString().slice(0,10);
  }
  openModal('expenseModalBg');
}
function editExpense(d){ openExpenseModal(d); }
function deleteExpense(id){
  confirmDelete(async ()=>{
    const fd=new FormData(); fd.append('id',id);
    const res = await fetch(`${API}?module=expense&action=delete`,{method:'POST',body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadExpenses(); } else toast(d.message,'error');
  });
}
document.getElementById('expenseForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const id = document.getElementById('expId').value;
  const fd = new FormData();
  fd.append('item_name', document.getElementById('expName').value);
  fd.append('amount', document.getElementById('expAmount').value);
  fd.append('txn_date', document.getElementById('expDate').value);
  fd.append('note', document.getElementById('expNote').value);
  let url = `${API}?module=expense&action=add`;
  if(id){ fd.append('id', id); url = `${API}?module=expense&action=update`; }
  const res = await fetch(url,{method:'POST',body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('expenseModalBg'); loadExpenses(); } else toast(d.message,'error');
});
loadExpenses();
</script>
</body>
</html>