<?php
$pageTitle = "Sales";
$pageSub = "All sales from stock and service jobs";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>
<div class="panel">
  <div class="section-head">
    <h2 style="margin:0;"><svg class="icon"><use href="#icon-wallet"/></svg> Sale Ledger</h2>
    <div class="search-box"><svg class="icon"><use href="#icon-search"/></svg><input type="text" placeholder="Search item or customer..." oninput="filterTable('saleBody', this.value)"></div>
  </div>
  <p style="color:var(--gray);font-size:12.5px;margin-bottom:14px;">Sales are recorded automatically when you sell stock items or deliver a paid service job.</p>
  <div class="table-wrap"><table>
    <thead><tr><th>Date</th><th>Item</th><th>Customer</th><th>Qty</th><th>Amount</th><th>Sold By</th><th>Action</th></tr></thead>
    <tbody id="saleBody"></tbody>
  </table></div>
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

async function loadSales(){
  const res = await fetch(`${API}?module=sale&action=list`);
  const d = await res.json();
  if(checkAuth(d)) return;
  const body = document.getElementById('saleBody');
  if(!d.success || d.data.length===0){ body.innerHTML=`<tr><td colspan="7" class="empty">No sale entries found</td></tr>`; return; }
  body.innerHTML = d.data.map(r=>`
    <tr>
      <td>${r.txn_date}</td><td>${r.item_name}</td>
      <td>${r.customer_name||'-'}${r.customer_phone?'<br><small style="color:var(--gray)">'+r.customer_phone+'</small>':''}</td>
      <td>${r.quantity}</td><td>${fmt(r.amount)}</td><td>${r.created_by_name||'-'}</td>
      <td class="action-btns">
        <button class="icon-btn print" onclick="showInvoiceChoice(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-print"/></svg></button>
        ${ROLE==='admin'?`<button class="icon-btn del" onclick="deleteSale(${r.id})"><svg class="icon" style="width:15px;height:15px"><use href="#icon-trash"/></svg></button>`:''}
      </td>
    </tr>`).join('');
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
function showInvoiceChoice(id){ lastTxnId=id; openModal('printChoiceModalBg'); }

async function printInvoice(printType){
  if(!lastTxnId) return;
  const res = await fetch(`${API}?module=sale&action=invoice&id=${lastTxnId}`);
  const d = await res.json();
  if(checkAuth(d)) return;
  if(!d.success){ toast('Could not load invoice','error'); return; }
  const txn = d.data; const s = d.settings; const currency = s.currency_symbol||CURRENCY;
  const total = Number(txn.amount).toLocaleString();
  let html='';
  if(printType==='thermal'){
    html = `<div style="width:280px;margin:0 auto;font-family:'Courier New',monospace;font-size:12px;color:#000;">
      <div style="text-align:center;margin-bottom:8px;"><div style="font-size:15px;font-weight:bold;">${s.shop_name||'Mobile Service POS'}</div>
      <div>${s.shop_address||''}</div><div>${s.shop_phone?'Phone: '+s.shop_phone:''}</div></div>
      <div style="border-top:1px dashed #000;margin:6px 0;"></div>
      <div>Date: ${txn.txn_date}</div><div>Invoice #: ${txn.id}</div>
      <div>Customer: ${txn.customer_name||'Walk-in'}</div><div>Phone: ${txn.customer_phone||'-'}</div>
      <div style="border-top:1px dashed #000;margin:6px 0;"></div>
      <table style="width:100%;font-size:12px;"><tr><td>Item</td><td style="text-align:right;">Qty</td><td style="text-align:right;">Amount</td></tr>
      <tr><td>${txn.item_name}</td><td style="text-align:right;">${txn.quantity}</td><td style="text-align:right;">${currency}${total}</td></tr></table>
      <div style="border-top:1px dashed #000;margin:6px 0;"></div>
      <div style="display:flex;justify-content:space-between;font-weight:bold;"><span>TOTAL</span><span>${currency} ${total}</span></div>
      <div style="text-align:center;margin-top:8px;">Thank you!</div></div>`;
  } else {
    html = `<div style="width:100%;max-width:700px;margin:0 auto;font-family:'Poppins',sans-serif;padding:30px;">
      <div style="display:flex;justify-content:space-between;border-bottom:2px solid #3b6ef5;padding-bottom:16px;margin-bottom:20px;">
        <div><div style="font-size:22px;font-weight:700;color:#3b6ef5;">${s.shop_name||'Mobile Service POS'}</div>
        <div style="font-size:12.5px;color:#6b7280;">${s.shop_address||''}</div><div style="font-size:12.5px;color:#6b7280;">${s.shop_phone?'Phone: '+s.shop_phone:''}</div></div>
        <div style="text-align:right;"><div style="font-size:20px;font-weight:700;">INVOICE</div>
        <div style="font-size:12.5px;color:#6b7280;">Invoice #: ${txn.id}</div><div style="font-size:12.5px;color:#6b7280;">Date: ${txn.txn_date}</div></div></div>
      <div style="margin-bottom:20px;"><div style="font-size:12px;color:#6b7280;text-transform:uppercase;">Bill To</div>
      <div style="font-size:14px;font-weight:600;">${txn.customer_name||'Walk-in Customer'}</div><div style="font-size:13px;color:#6b7280;">${txn.customer_phone||''}</div></div>
      <table style="width:100%;border-collapse:collapse;"><thead><tr style="background:#eef4ff;">
        <th style="text-align:left;padding:10px;">Item</th><th style="text-align:right;padding:10px;">Qty</th><th style="text-align:right;padding:10px;">Amount</th></tr></thead>
      <tbody><tr style="border-bottom:1px solid #e7ebf3;"><td style="padding:10px;">${txn.item_name}</td>
        <td style="padding:10px;text-align:right;">${txn.quantity}</td><td style="padding:10px;text-align:right;">${currency} ${total}</td></tr></tbody></table>
      <div style="display:flex;justify-content:flex-end;margin-top:14px;"><div style="width:220px;display:flex;justify-content:space-between;padding:8px 0;font-size:16px;font-weight:700;border-top:2px solid #1a1f2b;">
      <span>TOTAL</span><span>${currency} ${total}</span></div></div>
      <div style="margin-top:40px;text-align:center;color:#6b7280;font-size:12.5px;">Thank you for your business!</div></div>`;
  }
  document.getElementById('invoicePrintArea').innerHTML = html;
  closeModal('printChoiceModalBg');
  setTimeout(()=>window.print(), 200);
}
loadSales();
</script>
</body>
</html>