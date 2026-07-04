<?php $current = basename($_SERVER['PHP_SELF']); ?>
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
    <div style="display:flex;align-items:center;gap:12px;min-width:0;">
      <button class="menu-btn" id="menuBtn"><svg class="icon"><use href="#icon-menu"/></svg></button>
      <div style="min-width:0;"><h1><?php echo htmlspecialchars($pageTitle); ?></h1><div class="sub"><?php echo htmlspecialchars($pageSub ?? ''); ?></div></div>
    </div>
    <div class="topbar-actions">
      <div class="notif-wrap">
        <button class="icon-btn-top" id="notifBtn">
          <svg class="icon"><use href="#icon-bell"/></svg>
          <span class="notif-badge" id="notifBadge" style="display:none;">0</span>
        </button>
        <div class="notif-dropdown" id="notifDropdown">
          <div class="notif-header">Low Stock Alerts</div>
          <div id="notifList"><div class="notif-empty">Loading...</div></div>
        </div>
      </div>
      <button class="icon-btn-top" onclick="location.reload()"><svg class="icon"><use href="#icon-refresh"/></svg></button>
    </div>
  </div>