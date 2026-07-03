<?php
$pageTitle = "Mobile Stock";
$pageSub = "Button phones and smartphones";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>
<div class="panel">
  <div class="section-head">
    <h2 style="margin:0;"><svg class="icon"><use href="#icon-phone"/></svg> Mobile Stock</h2>
    <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search brand or model..." oninput="filterTable('itemBody', this.value)"></div>
    <button class="btn" onclick="openItemModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Mobile</button>
  </div>
  <div class="table-wrap"><table>
    <thead><tr><th>Type</th><th>Brand</th><th>Model</th><th>IMEI</th><th>Quantity</th><th>Purchase Price</th><th>Sale Price</th><th>Action</th></tr></thead>
    <tbody id="itemBody"></tbody>
  </table></div>
</div>

<div class="modal-bg" id="itemModalBg">
  <div class="modal">
    <h3 id="itemModalTitle">Add Mobile</h3>
    <form id="itemForm">
      <input type="hidden" id="itemId">
      <div class="field"><label>Phone Type</label>
        <select id="itemPhoneType"><option value="smartphone">Smartphone</option><option value="button">Button Phone</option></select>
      </div>
      <div class="field-row">
        <div class="field"><label>Brand</label><input type="text" id="itemBrand" placeholder="e.g. Samsung, Nokia" required></div>
        <div class="field"><label>Model</label><input type="text" id="itemModel" placeholder="e.g. Galaxy A15" required></div>
      </div>
      <div class="field"><label>IMEI (optional)</label><input type="text" id="itemImei"></div>
      <div class="field-row">
        <div class="field"><label>Quantity</label><input type="number" id="itemQty" required></div>
        <div class="field"><label>Reorder Level</label><input type="number" id="itemReorder" value="2" required></div>
      </div>
      <div class="field-row">
        <div class="field"><label>Purchase Price</label><input type="number" step="0.01" id="itemPurchase" required></div>
        <div class="field"><label>Sale Price</label><input type="number" step="0.01" id="itemSale" required></div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('itemModalBg')">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

<div class="modal-bg" id="sellModalBg">
  <div class="modal">
    <h3>Sell Mobile</h3>
    <form id="sellForm">
      <input type="hidden" id="sellId">
      <p id="sellAvailable" style="color:var(--gray);font-size:13px;margin-bottom:12px;"></p>
      <div class="field"><label>Quantity to Sell</label><input type="number" id="sellQty" min="1" required></div>
      <div class="field-row">
        <div class="field"><label>Customer Name (optional)</label><input type="text" id="sellCustomerName"></div>
        <div class="field"><label>Customer Phone (optional)</label><input type="text" id="sellCustomerPhone"></div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('sellModalBg')">Cancel</button>
        <button type="submit" class="btn green">Confirm Sale</button>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
const API='api.php'; const MODULE='mobile'; const CURRENCY='<?php echo $currency; ?>';
function fmt(n){ return CURRENCY+' '+Number(n).toLocaleString(); }

async function loadItems(){
  const res = await fetch(`${API}?module=${MODULE}&action=list`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('itemBody');
  if(!d.success || d.data.length===0){ body.innerHTML=`<tr><td colspan="8" class="empty">No records found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td><span class="badge ${r.phone_type}">${r.phone_type}</span></td>
      <td>${r.brand}</td><td>${r.model}</td><td>${r.imei||'-'}</td><td>${r.quantity}</td>
      <td>${fmt(r.purchase_price)}</td><td>${fmt(r.sale_price)}</td>
      <td class="action-btns">
        <button class="icon-btn sell" onclick='openSellModal(${JSON.stringify(r)})' title="Sell"><svg class="icon" style="width:15px;height:15px"><use href="#icon-cart"/></svg></button>
        <button class="icon-btn" onclick='editItem(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-edit"/></svg></button>
        <button class="icon-btn del" onclick="deleteItem(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>
      </td>
    </tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}

function openItemModal(data=null){
  if(data){
    document.getElementById('itemModalTitle').innerText='Update Mobile';
    document.getElementById('itemId').value=data.id;
    document.getElementById('itemPhoneType').value=data.phone_type;
    document.getElementById('itemBrand').value=data.brand;
    document.getElementById('itemModel').value=data.model;
    document.getElementById('itemImei').value=data.imei||'';
    document.getElementById('itemQty').value=data.quantity;
    document.getElementById('itemReorder').value=data.reorder_level;
    document.getElementById('itemPurchase').value=data.purchase_price;
    document.getElementById('itemSale').value=data.sale_price;
  } else {
    document.getElementById('itemModalTitle').innerText='Add Mobile';
    document.getElementById('itemForm').reset();
    document.getElementById('itemId').value='';
    document.getElementById('itemReorder').value=2;
  }
  openModal('itemModalBg');
}
function editItem(d){ openItemModal(d); }
function deleteItem(id){
  confirmDelete(async ()=>{
    const fd=new FormData(); fd.append('id',id);
    const res = await fetch(`${API}?module=${MODULE}&action=delete`,{method:'POST',body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadItems(); } else toast(d.message,'error');
  });
}
document.getElementById('itemForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const id = document.getElementById('itemId').value;
  const fd = new FormData();
  fd.append('phone_type', document.getElementById('itemPhoneType').value);
  fd.append('brand', document.getElementById('itemBrand').value);
  fd.append('model', document.getElementById('itemModel').value);
  fd.append('imei', document.getElementById('itemImei').value);
  fd.append('quantity', document.getElementById('itemQty').value);
  fd.append('reorder_level', document.getElementById('itemReorder').value);
  fd.append('purchase_price', document.getElementById('itemPurchase').value);
  fd.append('sale_price', document.getElementById('itemSale').value);
  let url = `${API}?module=${MODULE}&action=add`;
  if(id){ fd.append('id',id); url=`${API}?module=${MODULE}&action=update`; }
  const res = await fetch(url,{method:'POST',body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('itemModalBg'); loadItems(); } else toast(d.message,'error');
});

function openSellModal(data){
  document.getElementById('sellId').value = data.id;
  document.getElementById('sellAvailable').innerText = `${data.brand} ${data.model} — Available: ${data.quantity}`;
  document.getElementById('sellForm').reset();
  document.getElementById('sellId').value = data.id;
  document.getElementById('sellQty').max = data.quantity;
  openModal('sellModalBg');
}
document.getElementById('sellForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const fd = new FormData();
  fd.append('id', document.getElementById('sellId').value);
  fd.append('sell_qty', document.getElementById('sellQty').value);
  fd.append('customer_name', document.getElementById('sellCustomerName').value);
  fd.append('customer_phone', document.getElementById('sellCustomerPhone').value);
  const res = await fetch(`${API}?module=${MODULE}&action=sell`,{method:'POST',body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('sellModalBg'); loadItems(); } else toast(d.message,'error');
});
loadItems();
</script>
</body>
</html>