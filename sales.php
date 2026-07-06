<?php
$pageTitle = "Sales";
$pageSub = "All sales from stock (customer purchases)";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>
<style>
.category-select-row{display:flex;gap:8px;margin-bottom:14px;}
.category-select-row button{flex:1;padding:10px;border:1.5px solid #e7ebf3;border-radius:10px;background:#fff;cursor:pointer;font-size:12.5px;font-weight:600;color:#6b7280;}
.category-select-row button.active{background:#3b6ef5;color:#fff;border-color:#3b6ef5;}
.product-pick-list{max-height:220px;overflow-y:auto;border:1px solid #e7ebf3;border-radius:10px;margin-bottom:14px;}
.product-pick-item{display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border-bottom:1px solid #e7ebf3;cursor:pointer;transition:.15s;}
.product-pick-item:last-child{border-bottom:none;}
.product-pick-item:hover{background:#eef4ff;}
.product-pick-item.selected{background:#eef4ff;border-left:3px solid #3b6ef5;}
.product-pick-item b{font-size:12.5px;color:#1a1f2b;display:block;}
.product-pick-item small{font-size:11px;color:#6b7280;}
</style>

<div class="panel">
  <div class="section-head">
    <h2 style="margin:0;"><svg class="icon"><use href="#icon-wallet"/></svg> Sale Records</h2>
    <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search item or customer..." oninput="filterTable('saleBody', this.value)"></div>
    <button class="btn" onclick="openAddSaleModal()"><svg class="icon" style="width:14px;height:14px"><use href="#icon-plus"/></svg> Add Sale</button>
  </div>
  <p style="color:var(--gray);font-size:12.5px;margin-bottom:14px;">This shows all stock sales (accessories, parts, mobile). Service job payments appear in the Service Jobs page.</p>
  <div class="table-wrap"><table>
    <thead><tr><th>Date</th><th>Item</th><th>Category</th><th>Customer</th><th>Qty</th><th>Total</th><th>Paid</th><th>Due</th><th>Sold By</th><th>Action</th></tr></thead>
    <tbody id="saleBody"></tbody>
  </table></div>
</div>

<div class="modal-bg" id="addSaleModalBg">
  <div class="modal">
    <h3>Add Sale</h3>
    <p style="color:var(--gray);font-size:12.5px;margin-bottom:10px;">Select a category, then pick a product from stock to record a new sale.</p>
    <div class="category-select-row">
      <button type="button" class="active" data-cat="accessories" onclick="switchSaleCategory('accessories')">Accessories</button>
      <button type="button" data-cat="parts" onclick="switchSaleCategory('parts')">Mobile Parts</button>
      <button type="button" data-cat="mobile" onclick="switchSaleCategory('mobile')">Mobile</button>
    </div>
    <input type="text" placeholder="Search product..." style="width:100%;padding:9px 12px;border:1.5px solid #e7ebf3;border-radius:10px;font-size:13px;margin-bottom:10px;" oninput="filterSaleProducts(this.value)">
    <div class="product-pick-list" id="saleProductList"></div>
    <form id="addSaleForm">
      <input type="hidden" id="saleProductId">
      <input type="hidden" id="saleCategory" value="accessories">
      <div class="field-row">
        <div class="field"><label>Quantity</label><input type="number" id="saleQty" min="1" value="1" required oninput="calcAddSaleTotal()"></div>
        <div class="field"><label>Sale Price (per unit)</label><input type="number" step="0.01" id="salePrice" required oninput="calcAddSaleTotal()"></div>
      </div>
      <div class="field"><label>Discount (Optional)</label><input type="number" step="0.01" id="saleDiscount" value="0" oninput="calcAddSaleTotal()"></div>
      <div class="field-row">
        <div class="field"><label>Customer Name (optional)</label><input type="text" id="saleCustomerName"></div>
        <div class="field"><label>Customer Phone (optional)</label><input type="text" id="saleCustomerPhone"></div>
      </div>
      <div class="field" style="background:var(--bg);border-radius:10px;padding:10px 14px;">
        <div style="display:flex;justify-content:space-between;font-size:13px;font-weight:700;"><span>Total Amount</span><span id="addSaleTotalDisplay">৳ 0</span></div>
      </div>
      <div class="field"><label>Paid Amount (leave blank for full payment)</label><input type="number" step="0.01" id="salePaid" placeholder="e.g. 500 (rest becomes due)"></div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('addSaleModalBg')">Cancel</button>
        <button type="submit" class="btn green">Record Sale</button>
      </div>
    </form>
  </div>
</div>

<div class="modal-bg" id="payDueModalBg">
  <div class="modal">
    <h3>Record Payment</h3>
    <form id="payDueForm">
      <input type="hidden" id="payDueSaleId">
      <p id="payDueInfo" style="color:var(--gray);font-size:13px;margin-bottom:14px;"></p>
      <div class="field"><label>Payment Amount</label><input type="number" step="0.01" id="payDueAmount" required></div>
      <div class="modal-actions">
        <button type="button" class="btn outline" onclick="closeModal('payDueModalBg')">Cancel</button>
        <button type="submit" class="btn green">Confirm Payment</button>
      </div>
    </form>
  </div>
</div>

<div class="modal-bg" id="printChoiceModalBg">
  <div class="modal">
    <h3>Print Invoice</h3>
    <p style="color:var(--gray);font-size:13px;margin-bottom:14px;">Choose a printer format below.</p>
    <div class="field-row">
      <button type="button" class="btn outline" onclick="printInvoice('thermal')">Thermal Printer</button>
      <button type="button" class="btn outline" onclick="printInvoice('a4')">A4 Printer</button>
    </div>
    <div class="modal-actions"><button type="button" class="btn outline" onclick="closeModal('printChoiceModalBg')" style="flex:1">Close</button></div>
  </div>
</div>
<div id="invoicePrintArea" style="display:none;"></div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
const API='api.php'; const ROLE='<?php echo $role; ?>'; const CURRENCY='<?php echo $currency; ?>';
function fmt(n){ return CURRENCY+' '+Number(n).toLocaleString(); }
let lastTxnId=null;
let currentSaleCategory='accessories';
let saleProductsCache=[];
const sourceLabels = {accessories:'Accessories', parts:'Mobile Parts', mobile:'Mobile'};

async function loadSales(){
  const res = await fetch(`${API}?module=sale&action=list`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('saleBody');
  if(!d.success || d.data.length===0){ body.innerHTML=`<tr><td colspan="10" class="empty">No sale records found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>{
    const stockId = parseInt(r.stock_id) || 0;
    const canReturn = stockId > 0;
    const dueVal = parseFloat(r.due_amount) || 0;
    return `
    <tr>
      <td>${r.sale_date}</td><td>${r.item_name}</td>
      <td><span class="badge other">${sourceLabels[r.source]||r.source}</span></td>
      <td>${r.customer_name||'-'}${r.customer_phone?'<br><small style="color:var(--gray)">'+r.customer_phone+'</small>':''}</td>
      <td>${r.quantity}</td><td>${fmt(r.total_amount)}</td>
      <td style="color:var(--green);font-weight:600;">${fmt(r.paid_amount)}</td>
      <td>${dueVal>0?`<span class="due-text">${fmt(dueVal)}</span>`:'<span class="paid-text">Paid</span>'}</td>
      <td>${r.created_by||'-'}</td>
      <td class="action-btns">
        ${dueVal>0?`<button class="icon-btn pay" title="Record Payment" onclick='openPayDueModal(${JSON.stringify(r)})'><svg class="icon" style="width:15px;height:15px"><use href="#icon-cash"/></svg></button>`:''}
        <button class="icon-btn print" onclick="showInvoiceChoice(${r.id})" title="Print Invoice"><svg class="icon" style="width:15px;height:15px"><use href="#icon-print"/></svg></button>
        ${canReturn?`<button class="icon-btn" onclick="returnSale(${r.id})" title="Return / Refund"><svg class="icon" style="width:15px;height:15px"><use href="#icon-return"/></svg></button>`:''}
        ${ROLE==='admin'?`<button class="icon-btn del" onclick="deleteSale(${r.id})" title="Delete"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>`:''}
      </td>
    </tr>`;
  }).join('');
  gsap.fromTo(body.querySelectorAll('tr'),{opacity:0},{opacity:1,duration:.3,stagger:.03});
}

function deleteSale(id){
  confirmDelete(async ()=>{
    const fd=new FormData(); fd.append('id',id);
    const res = await fetch(`${API}?module=sale&action=delete`,{method:'POST',body:fd});
    const d = await res.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadSales(); } else toast(d.message,'error');
  });
}
function returnSale(id){
  Swal.fire({
    title:'Return this item?', text:'The sold quantity will be added back to stock and this sale entry will be removed.',
    icon:'question', showCancelButton:true, confirmButtonColor:'#3b6ef5', cancelButtonColor:'#6b7280',
    confirmButtonText:'Yes, return it'
  }).then(async res=>{
    if(!res.isConfirmed) return;
    const fd = new FormData(); fd.append('txn_id', id);
    const r = await fetch(`${API}?module=sale&action=return`,{method:'POST',body:fd});
    const d = await r.json();
    if(checkAuth(d)) return;
    if(d.success){ toast(d.message); loadSales(); } else toast(d.message,'error');
  });
}
function openPayDueModal(data){
  document.getElementById('payDueSaleId').value = data.id;
  document.getElementById('payDueInfo').innerText = `${data.item_name} — Due: ${fmt(data.due_amount)}`;
  document.getElementById('payDueAmount').value = data.due_amount;
  document.getElementById('payDueAmount').max = data.due_amount;
  openModal('payDueModalBg');
}
document.getElementById('payDueForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const fd = new FormData();
  fd.append('id', document.getElementById('payDueSaleId').value);
  fd.append('amount', document.getElementById('payDueAmount').value);
  const res = await fetch(`${API}?module=sale&action=pay`,{method:'POST',body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('payDueModalBg'); loadSales(); } else toast(d.message,'error');
});

function showInvoiceChoice(id){ lastTxnId=id; openModal('printChoiceModalBg'); }
async function printInvoice(printType){
  if(!lastTxnId) return;
  const res = await fetch(`${API}?module=sale&action=invoice&id=${lastTxnId}`);
  const d = await res.json();
  if(checkAuth(d)) return;
  if(!d.success){ toast('Could not load invoice','error'); return; }
  const txn = d.data; const s = d.settings; const currency = s.currency_symbol||CURRENCY;
  const total = Number(txn.total_amount).toLocaleString();
  let html='';
  if(printType==='thermal'){
    html = `<div style="width:280px;margin:0 auto;font-family:'Courier New',monospace;font-size:12px;color:#000;">
      <div style="text-align:center;margin-bottom:8px;"><div style="font-size:15px;font-weight:bold;">${s.shop_name||'Mobile Service POS'}</div>
      <div>${s.shop_address||''}</div><div>${s.shop_phone?'Phone: '+s.shop_phone:''}</div></div>
      <div style="border-top:1px dashed #000;margin:6px 0;"></div>
      <div>Date: ${txn.sale_date}</div><div>Invoice #: ${txn.id}</div>
      <div>Customer: ${txn.customer_name||'Walk-in'}</div><div>Phone: ${txn.customer_phone||'-'}</div>
      <div style="border-top:1px dashed #000;margin:6px 0;"></div>
      <table style="width:100%;font-size:12px;"><tr><td>Item</td><td style="text-align:right;">Qty</td><td style="text-align:right;">Amount</td></tr>
      <tr><td>${txn.item_name}</td><td style="text-align:right;">${txn.quantity}</td><td style="text-align:right;">${currency}${total}</td></tr></table>
      <div style="border-top:1px dashed #000;margin:6px 0;"></div>
      <div style="display:flex;justify-content:space-between;"><span>Paid</span><span>${currency} ${Number(txn.paid_amount).toLocaleString()}</span></div>
      <div style="display:flex;justify-content:space-between;"><span>Due</span><span>${currency} ${Number(txn.due_amount).toLocaleString()}</span></div>
      <div style="text-align:center;margin-top:8px;">Thank you!</div></div>`;
  } else {
    html = `<div style="width:100%;max-width:700px;margin:0 auto;font-family:'Poppins',sans-serif;padding:30px;">
      <div style="display:flex;justify-content:space-between;border-bottom:2px solid #3b6ef5;padding-bottom:16px;margin-bottom:20px;">
        <div><div style="font-size:22px;font-weight:700;color:#3b6ef5;">${s.shop_name||'Mobile Service POS'}</div>
        <div style="font-size:12.5px;color:#6b7280;">${s.shop_address||''}</div><div style="font-size:12.5px;color:#6b7280;">${s.shop_phone?'Phone: '+s.shop_phone:''}</div></div>
        <div style="text-align:right;"><div style="font-size:20px;font-weight:700;">INVOICE</div>
        <div style="font-size:12.5px;color:#6b7280;">Invoice #: ${txn.id}</div><div style="font-size:12.5px;color:#6b7280;">Date: ${txn.sale_date}</div></div></div>
      <div style="margin-bottom:20px;"><div style="font-size:12px;color:#6b7280;text-transform:uppercase;">Bill To</div>
      <div style="font-size:14px;font-weight:600;">${txn.customer_name||'Walk-in Customer'}</div><div style="font-size:13px;color:#6b7280;">${txn.customer_phone||''}</div></div>
      <table style="width:100%;border-collapse:collapse;"><thead><tr style="background:#eef4ff;">
        <th style="text-align:left;padding:10px;">Item</th><th style="text-align:right;padding:10px;">Qty</th><th style="text-align:right;padding:10px;">Amount</th></tr></thead>
      <tbody><tr style="border-bottom:1px solid #e7ebf3;"><td style="padding:10px;">${txn.item_name}</td>
        <td style="padding:10px;text-align:right;">${txn.quantity}</td><td style="padding:10px;text-align:right;">${currency} ${total}</td></tr></tbody></table>
      <div style="display:flex;justify-content:flex-end;margin-top:14px;"><div style="width:240px;">
        <div style="display:flex;justify-content:space-between;padding:4px 0;font-size:13px;"><span>Paid</span><span>${currency} ${Number(txn.paid_amount).toLocaleString()}</span></div>
        <div style="display:flex;justify-content:space-between;padding:4px 0;font-size:13px;color:#dc2626;"><span>Due</span><span>${currency} ${Number(txn.due_amount).toLocaleString()}</span></div>
        <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:16px;font-weight:700;border-top:2px solid #1a1f2b;"><span>TOTAL</span><span>${currency} ${total}</span></div>
      </div></div>
      <div style="margin-top:40px;text-align:center;color:#6b7280;font-size:12.5px;">Thank you for your business!</div></div>`;
  }
  document.getElementById('invoicePrintArea').innerHTML = html;
  closeModal('printChoiceModalBg');
  setTimeout(()=>window.print(), 200);
}

function openAddSaleModal(){
  document.getElementById('addSaleForm').reset();
  switchSaleCategory('accessories');
  openModal('addSaleModalBg');
}
async function switchSaleCategory(cat){
  currentSaleCategory = cat;
  document.getElementById('saleCategory').value = cat;
  document.querySelectorAll('.category-select-row button').forEach(b=>b.classList.remove('active'));
  document.querySelector(`.category-select-row button[data-cat="${cat}"]`).classList.add('active');
  const res = await fetch(`${API}?module=${cat}&action=list`);
  const d = await res.json();
  saleProductsCache = d.success ? d.data : [];
  renderSaleProductList(saleProductsCache);
  document.getElementById('saleProductId').value = '';
  document.getElementById('salePrice').value = '';
  calcAddSaleTotal();
}
function renderSaleProductList(list){
  const container = document.getElementById('saleProductList');
  if(!list || list.length===0){ container.innerHTML = `<div class="empty">No items in this category</div>`; return; }
  container.innerHTML = list.map(p=>{
    const name = currentSaleCategory==='mobile' ? `${p.brand} ${p.model}` : p.model;
    return `
    <div class="product-pick-item" data-id="${p.id}" onclick='selectSaleProduct(${JSON.stringify(p)})'>
      <div><b>${name}</b><small>Stock: ${p.quantity}${p.category_name?' • '+p.category_name:''}</small></div>
      <div style="font-size:12.5px;font-weight:600;color:#3b6ef5;">${p.sale_price>0?fmt(p.sale_price):'Set price'}</div>
    </div>`;
  }).join('');
}
function filterSaleProducts(query){
  query = query.toLowerCase();
  const filtered = saleProductsCache.filter(p=>{
    const name = currentSaleCategory==='mobile' ? `${p.brand} ${p.model}` : p.model;
    return name.toLowerCase().includes(query);
  });
  renderSaleProductList(filtered);
}
function selectSaleProduct(p){
  document.getElementById('saleProductId').value = p.id;
  document.getElementById('salePrice').value = p.sale_price>0?p.sale_price:'';
  document.querySelectorAll('.product-pick-item').forEach(el=>el.classList.remove('selected'));
  document.querySelector(`.product-pick-item[data-id="${p.id}"]`).classList.add('selected');
  document.getElementById('saleQty').max = p.quantity;
  calcAddSaleTotal();
}
function calcAddSaleTotal(){
  const qty = parseFloat(document.getElementById('saleQty').value) || 0;
  const price = parseFloat(document.getElementById('salePrice').value) || 0;
  const discount = parseFloat(document.getElementById('saleDiscount').value) || 0;
  let total = (qty*price) - discount;
  if(total < 0) total = 0;
  document.getElementById('addSaleTotalDisplay').innerText = fmt(total);
}
document.getElementById('addSaleForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const productId = document.getElementById('saleProductId').value;
  if(!productId){ toast('Please select a product first','error'); return; }
  const fd = new FormData();
  fd.append('id', productId);
  fd.append('sell_qty', document.getElementById('saleQty').value);
  fd.append('sale_price', document.getElementById('salePrice').value);
  fd.append('discount', document.getElementById('saleDiscount').value || 0);
  fd.append('customer_name', document.getElementById('saleCustomerName').value);
  fd.append('customer_phone', document.getElementById('saleCustomerPhone').value);
  const paidVal = document.getElementById('salePaid').value;
  if(paidVal !== '') fd.append('paid_amount', paidVal);
  const res = await fetch(`${API}?module=${currentSaleCategory}&action=sell`,{method:'POST',body:fd});
  const d = await res.json();
  if(checkAuth(d)) return;
  if(d.success){ toast(d.message); closeModal('addSaleModalBg'); loadSales(); } else toast(d.message,'error');
});

loadSales();
</script>
</body>
</html>