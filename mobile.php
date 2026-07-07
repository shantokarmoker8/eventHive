<?php
$pageTitle = "Mobile Stock";
$pageSub = "Button phones and smartphones";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
$canEdit = hasPermission('mobile_edit');
$canDelete = hasPermission('mobile_delete');
$canSell = hasPermission('mobile_sell');
?>
<style>
.due-notice{background:#fffaeb;border:1px solid #fde68a;border-radius:10px;padding:10px 14px;font-size:12px;color:#92400e;margin-bottom:14px;}
</style>

<div class="panel">
  <div class="section-head">
    <h2 style="margin:0;"><svg class="icon"><use href="#icon-phone"/></svg> Mobile Stock</h2>
    <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search brand or model..." oninput="applyFilters()" id="searchInput"></div>
    <?php if($canEdit): ?><button class="btn" onclick="openItemModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Mobile</button><?php endif; ?>
  </div>

  <div class="filter-row">
    <select id="filterType" onchange="applyFilters()">
      <option value="">All Types</option>
      <option value="smartphone">Smartphone</option>
      <option value="button">Button Phone</option>
    </select>
    <select id="filterSort" onchange="applyFilters()">
      <option value="">Sort By</option>
      <option value="price_asc">Price: Low to High</option>
      <option value="price_desc">Price: High to Low</option>
      <option value="stock_asc">Stock: Low to High</option>
      <option value="stock_desc">Stock: High to Low</option>
    </select>
  </div>

  <div class="table-wrap"><table>
    <thead><tr><th>Type</th><th>Brand</th><th>Model</th><th>IMEI</th><th>Quantity</th><th>Purchase Price</th><th>Sale Price</th><th>Supplier</th><th>Action</th></tr></thead>
    <tbody id="itemBody"></tbody>
  </table></div>
</div>

<div class="modal-bg" id="itemModalBg">
  <div class="modal">
    <h3 id="itemModalTitle">Add Mobile</h3>
    <div class="due-notice">Supplier is required. The full purchase amount will be added as a due to the selected supplier. You can pay it later from the Suppliers page.</div>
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
        <div class="field"><label>Purchase Price (per unit)</label><input type="number" step="0.01" id="itemPurchase" required></div>
        <div class="field"><label>Sale Price (Optional)</label><input type="number" step="0.01" id="itemSale" placeholder="Can set later during sale"></div>
      </div>
      <div class="field">
        <label>Supplier (Required)</label>
        <div class="field-with-btn">
          <div class="field"><select id="itemSupplier" required><option value="">-- Select Supplier --</option></select></div>
          <button type="button" class="mini-add-btn" onclick="openQuickSupplierModal()" title="Add New Supplier">
            <svg class="icon" style="width:17px;height:17px"><use href="#icon-plus"/></svg>
          </button>
        </div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('itemModalBg')">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

<div class="modal-bg" id="quickSupplierModalBg">
  <div class="modal">
    <h3>Add New Supplier</h3>
    <form id="quickSupplierForm">
      <div class="field"><label>Supplier Name</label><input type="text" id="qsName" required></div>
      <div class="field"><label>Phone (optional)</label><input type="text" id="qsPhone"></div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('quickSupplierModalBg')">Cancel</button>
        <button type="submit" class="btn">Add Supplier</button>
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
      <div class="field-row">
        <div class="field"><label>Quantity to Sell</label><input type="number" id="sellQty" min="1" required oninput="calcSellTotal()"></div>
        <div class="field"><label>Sale Price (per unit)</label><input type="number" step="0.01" id="sellPrice" required oninput="calcSellTotal()"></div>
      </div>
      <div class="field"><label>Discount (Optional)</label><input type="number" step="0.01" id="sellDiscount" value="0" oninput="calcSellTotal()"></div>
      <div class="field-row">
        <div class="field"><label>Customer Name (optional)</label><input type="text" id="sellCustomerName"></div>
        <div class="field"><label>Customer Phone (optional)</label><input type="text" id="sellCustomerPhone"></div>
      </div>
      <div class="field" style="background:var(--bg);border-radius:10px;padding:10px 14px;">
        <div style="display:flex;justify-content:space-between;font-size:13px;font-weight:700;"><span>Total Amount</span><span id="sellTotalDisplay">৳ 0</span></div>
      </div>
      <div class="field"><label>Paid Amount (leave blank for full payment)</label><input type="number" step="0.01" id="sellPaid" placeholder="e.g. 5000 (rest becomes customer due)"></div>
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
let suppliersCache = [];
let itemsCache = [];

async function loadSuppliersForSelect(targetId, selectedId=0){
  const res = await fetch(`${API}?module=supplier&action=list`);
  const d = await res.json();
  if(d.success) suppliersCache = d.data;
  const sel = document.getElementById(targetId);
  sel.innerHTML = '<option value="">-- Select Supplier --</option>' + suppliersCache.map(s=>`<option value="${s.id}">${s.name}</option>`).join('');
  sel.value = selectedId || '';
}
function openQuickSupplierModal(){
  document.getElementById('itemModalBg').style.display='none';
  document.getElementById('quickSupplierForm').reset();
  openModal('quickSupplierModalBg');
}
document.getElementById('quickSupplierForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const fd = new FormData();
  fd.append('name', document.getElementById('qsName').value);
  fd.append('phone', document.getElementById('qsPhone').value);
  const res = await fetch(`${API}?module=supplier&action=add`, {method:'POST', body:fd});
  const d = await res.json();
  if(d.success){
    toast(d.message);
    closeModal('quickSupplierModalBg');
    await loadSuppliersForSelect('itemSupplier', d.id);
    setTimeout(()=>{ document.getElementById('itemModalBg').style.display='flex'; }, 220);
  } else toast(d.message,'error');
});

async function loadItems(){
  const res = await fetch(`${API}?module=${MODULE}&action=list`);
  const d = await res.json();
  if(checkAuth(d)) return;
  itemsCache = d.success ? d.data : [];
  applyFilters();
}
function applyFilters(){
  let list = [...itemsCache];
  const query = (document.getElementById('searchInput').value||'').toLowerCase();
  const typeVal = document.getElementById('filterType').value;
  const sortVal = document.getElementById('filterSort').value;

  if(query) list = list.filter(r => (r.brand+' '+r.model).toLowerCase().includes(query) || (r.imei||'').includes(query));
  if(typeVal) list = list.filter(r => r.phone_type === typeVal);

  if(sortVal === 'price_asc') list.sort((a,b)=> (a.sale_price||0) - (b.sale_price||0));
  if(sortVal === 'price_desc') list.sort((a,b)=> (b.sale_price||0) - (a.sale_price||0));
  if(sortVal === 'stock_asc') list.sort((a,b)=> a.quantity - b.quantity);
  if(sortVal === 'stock_desc') list.sort((a,b)=> b.quantity - a.quantity);

  renderItems(list);
}
function renderItems(list){
  const body = document.getElementById('itemBody');
  const canEdit = <?php echo $canEdit ? 'true' : 'false'; ?>;
  const canDelete = <?php echo $canDelete ? 'true' : 'false'; ?>;
  const canSell = <?php echo $canSell ? 'true' : 'false'; ?>;
  if(!list || list.length===0){ body.innerHTML=`<tr><td colspan="9" class="empty">No records found</td></tr>`; return; }
  body.innerHTML = list.map(r=>`
    <tr>
      <td><span class="badge ${r.phone_type}">${r.phone_type}</span></td>
      <td>${r.brand}</td><td>${r.model}</td><td>${r.imei||'-'}</td><td>${r.quantity}</td>
      <td>${fmt(r.purchase_price)}</td>
      <td>${r.sale_price>0?fmt(r.sale_price):'<span style="color:var(--gray)">Not set</span>'}</td>
      <td>${r.supplier_name||'-'}</td>
      <td class="action-btns">
        ${canSell?`<button class="icon-btn sell" onclick='openSellModal(${JSON.stringify(r)})' title="Sell"><svg class="icon" style="width:15px;height:15px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg></button>`:''}
        ${canEdit?`<button class="icon-btn" onclick='editItem(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-edit"/></svg></button>`:''}
        ${canDelete?`<button class="icon-btn del" onclick="deleteItem(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>`:''}
      </td>
    </tr>`).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}

async function openItemModal(data=null){
  await loadSuppliersForSelect('itemSupplier', data ? data.supplier_id : '');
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
    document.getElementById('itemSale').value=data.sale_price>0?data.sale_price:'';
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
  const supplierId = document.getElementById('itemSupplier').value;
  if(!supplierId){ toast('Supplier is required','error'); return; }
  const id = document.getElementById('itemId').value;
  const fd = new FormData();
  fd.append('phone_type', document.getElementById('itemPhoneType').value);
  fd.append('brand', document.getElementById('itemBrand').value);
  fd.append('model', document.getElementById('itemModel').value);
  fd.append('imei', document.getElementById('itemImei').value);
  fd.append('quantity', document.getElementById('itemQty').value);
  fd.append('reorder_level', document.getElementById('itemReorder').value);
  fd.append('purchase_price', document.getElementById('itemPurchase').value);
  fd.append('sale_price', document.getElementById('itemSale').value || 0);
  fd.append('supplier_id', supplierId);
  let url = `${API}?module=${MODULE}&action=add`;
  if(id){ fd.append('id',id); url=`${API}?module=${MODULE}&action=update`; }
  const res = await fetch(url,{method:'POST',body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('itemModalBg'); loadItems(); } else toast(d.message,'error');
});

function calcSellTotal(){
  const qty = parseFloat(document.getElementById('sellQty').value) || 0;
  const price = parseFloat(document.getElementById('sellPrice').value) || 0;
  const discount = parseFloat(document.getElementById('sellDiscount').value) || 0;
  let total = (qty*price) - discount;
  if(total < 0) total = 0;
  document.getElementById('sellTotalDisplay').innerText = fmt(total);
}
function openSellModal(data){
  document.getElementById('sellId').value = data.id;
  document.getElementById('sellAvailable').innerText = `${data.brand} ${data.model} — Available: ${data.quantity}`;
  document.getElementById('sellForm').reset();
  document.getElementById('sellId').value = data.id;
  document.getElementById('sellQty').max = data.quantity;
  document.getElementById('sellQty').value = 1;
  document.getElementById('sellPrice').value = data.sale_price>0?data.sale_price:'';
  document.getElementById('sellDiscount').value = 0;
  calcSellTotal();
  openModal('sellModalBg');
}
document.getElementById('sellForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const fd = new FormData();
  fd.append('id', document.getElementById('sellId').value);
  fd.append('sell_qty', document.getElementById('sellQty').value);
  fd.append('sale_price', document.getElementById('sellPrice').value);
  fd.append('discount', document.getElementById('sellDiscount').value || 0);
  fd.append('customer_name', document.getElementById('sellCustomerName').value);
  fd.append('customer_phone', document.getElementById('sellCustomerPhone').value);
  const paidVal = document.getElementById('sellPaid').value;
  if(paidVal !== '') fd.append('paid_amount', paidVal);
  const res = await fetch(`${API}?module=${MODULE}&action=sell`,{method:'POST',body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('sellModalBg'); loadItems(); } else toast(d.message,'error');
});
loadItems();
</script>
</body>
</html>