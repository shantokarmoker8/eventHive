<?php $current = basename($_SERVER['PHP_SELF']); ?>
<style>
.sidebar{
  width:250px;background:#fff;border-right:1px solid #e7ebf3;padding:20px 14px;
  position:fixed;height:100vh;top:0;left:0;display:flex;flex-direction:column;gap:3px;
  transition:transform .3s;z-index:100;overflow-y:auto;
}
.brand{display:flex;align-items:center;gap:10px;padding:6px 10px 20px;font-weight:600;font-size:15px;color:#1a1f2b;}
.brand-icon{width:36px;height:36px;border-radius:10px;background:#eef4ff;display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0;}
.brand-icon img{width:100%;height:100%;object-fit:contain;padding:5px;}
.nav-group-label{font-size:10.5px;color:#a3acbb;text-transform:uppercase;letter-spacing:.5px;padding:13px 12px 6px;font-weight:600;}
.nav-item{display:flex;align-items:center;gap:11px;padding:10px 12px;border-radius:10px;color:#4b5563;text-decoration:none;cursor:pointer;font-size:13.5px;transition:.2s;font-weight:500;}
.nav-item:hover{background:#eef4ff;color:#3b6ef5;}
.nav-item.active{background:#3b6ef5;color:#fff;}
.sidebar-footer{margin-top:auto;padding-top:14px;border-top:1px solid #e7ebf3;}
.user-box{display:flex;align-items:center;gap:10px;font-size:13px;padding:8px 10px;}
.avatar{width:34px;height:34px;border-radius:10px;background:#3b6ef5;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:600;font-size:13px;flex-shrink:0;}
.user-meta{overflow:hidden;}
.user-meta div{white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#1a1f2b;}
.user-meta small{color:#6b7280;font-size:11px;text-transform:capitalize;}
.logout-link{display:flex;align-items:center;gap:10px;padding:9px 12px;color:#dc2626;text-decoration:none;font-size:13px;margin-top:4px;border-radius:10px;transition:.2s;font-weight:500;}
.logout-link:hover{background:#fef2f2;}
.overlay{display:none;position:fixed;inset:0;background:rgba(26,31,43,.35);z-index:90;}

.main{margin-left:250px;flex:1;padding:24px 28px;min-width:0;width:calc(100% - 250px);}

.topbar{
  display:flex;justify-content:space-between;align-items:center;
  margin-bottom:22px;gap:12px;flex-wrap:wrap;
}
.topbar-left{display:flex;align-items:center;gap:12px;min-width:0;flex:1;}
.topbar-left h1{font-size:19px;font-weight:600;color:#1a1f2b;margin:0;line-height:1.2;}
.topbar-left .sub{color:#6b7280;font-size:12.5px;margin-top:2px;}
.menu-btn{display:none;background:#fff;border:1px solid #e7ebf3;border-radius:10px;padding:8px;cursor:pointer;flex-shrink:0;align-items:center;justify-content:center;}

.topbar-actions{display:flex;align-items:center;gap:8px;flex-shrink:0;}
.icon-circle-btn{
  width:38px;height:38px;border-radius:50%;border:1px solid #e7ebf3;background:#fff;cursor:pointer;
  display:flex;align-items:center;justify-content:center;color:#6b7280;transition:.2s;position:relative;flex-shrink:0;
}
.icon-circle-btn:hover{background:#eef4ff;color:#3b6ef5;border-color:#dbe8ff;}
.icon-circle-btn.logout-btn:hover{background:#fef2f2;color:#dc2626;border-color:#fecaca;}

.notif-wrap{position:relative;}
.notif-badge{
  position:absolute;top:-3px;right:-3px;background:#dc2626;color:#fff;font-size:10px;font-weight:700;
  min-width:16px;height:16px;border-radius:8px;display:flex;align-items:center;justify-content:center;padding:0 3px;
  border:2px solid #fff;
}
.notif-dropdown{
  display:none;position:absolute;right:0;top:calc(100% + 10px);width:280px;max-height:340px;overflow-y:auto;
  background:#fff;border:1px solid #e7ebf3;border-radius:14px;box-shadow:0 10px 30px rgba(26,31,43,.14);z-index:150;
}
.notif-dropdown.show{display:block;}
.notif-header{padding:12px 14px;font-size:13px;font-weight:600;border-bottom:1px solid #e7ebf3;color:#1a1f2b;}
.notif-item{display:flex;justify-content:space-between;align-items:center;gap:8px;padding:10px 14px;border-bottom:1px solid #e7ebf3;font-size:12.5px;color:#1a1f2b;}
.notif-item:last-child{border:none;}
.notif-item small{color:#6b7280;}
.notif-item .low-tag{background:#fef2f2;color:#dc2626;padding:3px 8px;border-radius:6px;font-size:11px;font-weight:600;flex-shrink:0;}
.notif-empty{padding:16px 14px;font-size:12.5px;color:#6b7280;text-align:center;}

@media(max-width:1024px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;width:100%;padding:20px;}
  .menu-btn{display:flex;}
  .overlay.show{display:block;}
}
@media(max-width:640px){
  .main{padding:16px;}
  .topbar-left h1{font-size:16px;}
  .topbar-left .sub{display:none;}
  .icon-circle-btn{width:34px;height:34px;}
  .notif-dropdown{width:230px;right:-30px;}
}
</style>

<aside class="sidebar" id="sidebar">
  <div class="brand">
    <div class="brand-icon"><img src="assets/logo.png" alt="Logo"></div>
    <span><?php echo htmlspecialchars($_SESSION['shop_name'] ?? 'Mobile Service POS'); ?></span>
  </div>

  <a class="nav-item <?php echo $current=='index.php'?'active':''; ?>" href="index.php"><svg class="icon"><use href="#icon-grid"/></svg> Dashboard</a>

  <div class="nav-group-label">Repair Jobs</div>
  <a class="nav-item <?php echo $current=='jobs.php'?'active':''; ?>" href="jobs.php"><svg class="icon"><use href="#icon-tool"/></svg> Service Jobs</a>
  <a class="nav-item <?php echo $current=='customers.php'?'active':''; ?>" href="customers.php"><svg class="icon"><use href="#icon-users"/></svg> Customers</a>

  <div class="nav-group-label">Inventory</div>
  <a class="nav-item <?php echo $current=='accessories.php'?'active':''; ?>" href="accessories.php"><svg class="icon"><use href="#icon-plug"/></svg> Accessories Stock</a>
  <a class="nav-item <?php echo $current=='parts.php'?'active':''; ?>" href="parts.php"><svg class="icon"><use href="#icon-display"/></svg> Mobile Parts Stock</a>
  <a class="nav-item <?php echo $current=='mobile.php'?'active':''; ?>" href="mobile.php"><svg class="icon"><use href="#icon-phone"/></svg> Mobile Stock</a>
  <?php if($role==='admin'): ?>
  <a class="nav-item <?php echo $current=='suppliers.php'?'active':''; ?>" href="suppliers.php"><svg class="icon"><use href="#icon-truck"/></svg> Suppliers</a>
  <?php endif; ?>

  <div class="nav-group-label">Finance</div>
  <a class="nav-item <?php echo $current=='sales.php'?'active':''; ?>" href="sales.php"><svg class="icon"><use href="#icon-wallet"/></svg> Sales</a>
  <a class="nav-item <?php echo $current=='expenses.php'?'active':''; ?>" href="expenses.php"><svg class="icon"><use href="#icon-exchange"/></svg> Expenses</a>
  <?php if($role==='admin'): ?>
  <a class="nav-item <?php echo $current=='reports.php'?'active':''; ?>" href="reports.php"><svg class="icon"><use href="#icon-chart"/></svg> Reports</a>
  <div class="nav-group-label">Administration</div>
  <a class="nav-item <?php echo $current=='settings.php'?'active':''; ?>" href="settings.php"><svg class="icon"><use href="#icon-shield"/></svg> Settings</a>
  <?php endif; ?>

  <div class="sidebar-footer">
    <div class="user-box">
      <div class="avatar"><?php echo strtoupper(substr($fullName,0,1)); ?></div>
      <div class="user-meta"><div><?php echo $fullName; ?></div><small><?php echo htmlspecialchars($role); ?></small></div>
    </div>
    <a href="logout.php" class="logout-link"><svg class="icon" style="width:15px;height:15px"><use href="#icon-logout"/></svg> Sign Out</a>
  </div>
</aside>
<div class="overlay" id="overlay"></div>

<main class="main">
  <div class="topbar">
    <div class="topbar-left">
      <button class="menu-btn" id="menuBtn"><svg class="icon"><use href="#icon-menu"/></svg></button>
      <div style="min-width:0;">
        <h1><?php echo htmlspecialchars($pageTitle); ?></h1>
        <div class="sub"><?php echo htmlspecialchars($pageSub ?? ''); ?></div>
      </div>
    </div>
    <div class="topbar-actions">
      <div class="notif-wrap">
        <button class="icon-circle-btn" id="notifBtn">
          <svg class="icon" style="width:17px;height:17px"><use href="#icon-bell"/></svg>
          <span class="notif-badge" id="notifBadge" style="display:none;">0</span>
        </button>
        <div class="notif-dropdown" id="notifDropdown">
          <div class="notif-header">Low Stock Alerts</div>
          <div id="notifList"><div class="notif-empty">Loading...</div></div>
        </div>
      </div>
      <a href="logout.php" class="icon-circle-btn logout-btn" title="Sign Out">
        <svg class="icon" style="width:17px;height:17px"><use href="#icon-logout"/></svg>
      </a>
    </div>
  </div>

<script>
(function(){
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('overlay');
  const menuBtn = document.getElementById('menuBtn');
  if(menuBtn){
    menuBtn.addEventListener('click', function(){
      sidebar.classList.add('open');
      overlay.classList.add('show');
    });
    overlay.addEventListener('click', function(){
      sidebar.classList.remove('open');
      overlay.classList.remove('show');
    });
  }

  const notifBtn = document.getElementById('notifBtn');
  const notifDropdown = document.getElementById('notifDropdown');
  if(notifBtn && notifDropdown){
    loadNotifications();
    notifBtn.addEventListener('click', function(e){
      e.stopPropagation();
      notifDropdown.classList.toggle('show');
    });
    document.addEventListener('click', function(e){
      if(!notifDropdown.contains(e.target) && e.target !== notifBtn && !notifBtn.contains(e.target)){
        notifDropdown.classList.remove('show');
      }
    });
  }

  async function loadNotifications(){
    try{
      const res = await fetch('api.php?module=dashboard&action=lowstock');
      const d = await res.json();
      if(!d.success) return;
      const badge = document.getElementById('notifBadge');
      const list = document.getElementById('notifList');
      if(!badge || !list) return;
      if(d.data.length===0){
        badge.style.display='none';
        list.innerHTML = '<div class="notif-empty">All stock levels are healthy</div>';
      } else {
        badge.style.display='flex';
        badge.innerText = d.data.length;
        list.innerHTML = d.data.map(function(i){
          return '<div class="notif-item"><span>'+i.model+' <small>('+i.category+')</small></span><span class="low-tag">'+i.quantity+' left</span></div>';
        }).join('');
      }
    } catch(err){ console.error(err); }
  }
})();
</script>