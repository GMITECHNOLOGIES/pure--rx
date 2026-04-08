<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$result = mysqli_query($conn,"SELECT p.*, s.supplier_name, m.medicine_name FROM purchases p JOIN suppliers s ON p.supplier_id=s.id JOIN medicines m ON p.medicine_id=m.id ORDER BY p.id DESC");
$settings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM settings WHERE id=1"));

$SIDEBAR_ACTIVE = 'purchases';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Purchases — <?php echo htmlspecialchars($settings['shop_name']); ?></title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',system-ui,sans-serif;background:#F5F5F7;color:#1D1D1F;display:flex;min-height:100vh;}
a{text-decoration:none;color:inherit;}
.glass-sidebar{background:rgba(255,255,255,0.82);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);border-right:1px solid rgba(0,0,0,0.07);}
.nav-item{display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:12px;color:#6E6E73;font-size:13.5px;font-weight:500;transition:all .18s;width:100%;text-align:left;border:none;background:none;text-decoration:none;}
.nav-item:hover{background:rgba(0,0,0,0.05);color:#1D1D1F;}
.nav-item.active{background:#F3E5F5;color:#7B1FA2;font-weight:600;}
.nav-icon{width:30px;height:30px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.section-label{font-size:10px;font-weight:600;color:#6E6E73;letter-spacing:.8px;text-transform:uppercase;padding:0 6px;margin-bottom:4px;}
.card{background:#fff;border:1px solid rgba(0,0,0,0.06);border-radius:18px;box-shadow:0 1px 8px rgba(0,0,0,0.04);}
.btn-purple{background:#7B1FA2;color:#fff;border:none;border-radius:10px;font-weight:600;font-size:13px;padding:9px 16px;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:background .18s;font-family:inherit;text-decoration:none;}
.btn-purple:hover{background:#6A1B9A;}
.data-table{width:100%;border-collapse:collapse;font-size:13.5px;}
.data-table thead th{padding:10px 20px;font-size:11px;font-weight:600;color:#6E6E73;text-transform:uppercase;letter-spacing:.6px;text-align:left;background:#FAFAFA;border-bottom:1px solid rgba(0,0,0,0.06);}
.data-table tbody tr{border-bottom:1px solid rgba(0,0,0,0.04);transition:background .12s;}
.data-table tbody tr:hover{background:#F9FAFB;}
.data-table tbody td{padding:12px 20px;}
.data-table tbody tr:last-child{border-bottom:none;}
@keyframes fadeUp{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
.anim{animation:fadeUp .35s ease both;}
.d1{animation-delay:.05s}.d2{animation-delay:.10s}.d3{animation-delay:.15s}
::-webkit-scrollbar{width:4px;} ::-webkit-scrollbar-thumb{background:rgba(0,0,0,0.12);border-radius:10px;}
</style>
</head>
<body>

<nav class="glass-sidebar" style="width:232px;height:100vh;position:fixed;top:0;left:0;display:flex;flex-direction:column;padding:22px 12px;z-index:100;overflow-y:auto;flex-shrink:0;">
  <div style="display:flex;align-items:center;gap:10px;padding:4px 6px;margin-bottom:24px;">
    <div style="width:36px;height:36px;border-radius:10px;background:#0071E3;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M12 2v8H4a1 1 0 00-1 1v2a1 1 0 001 1h8v8h2a1 1 0 001-1v-8h8v-2a1 1 0 00-1-1h-8V2h-2a1 1 0 00-1 1z" fill="#fff"/></svg></div>
    <div><div style="font-size:15px;font-weight:700;color:#1D1D1F;"><?php echo htmlspecialchars($settings['shop_name']); ?></div><div style="font-size:11px;color:#6E6E73;">Admin Dashboard</div></div>
  </div>
  <div class="section-label">Overview</div>
  <div style="display:flex;flex-direction:column;gap:2px;margin-bottom:12px;margin-top:4px;">
    <a href="../dashboard/index.php" class="nav-item"><span class="nav-icon" style="background:#E3F2FD;"><i data-lucide="layout-dashboard" style="width:15px;height:15px;color:#0071E3;"></i></span>Dashboard</a>
    <a href="../reports/analytics.php" class="nav-item"><span class="nav-icon" style="background:#F3E5F5;"><i data-lucide="bar-chart-3" style="width:15px;height:15px;color:#7B1FA2;"></i></span>Analytics</a>
  </div>
  <div class="section-label">Management</div>
  <div style="display:flex;flex-direction:column;gap:2px;margin-bottom:12px;margin-top:4px;">
    <a href="../medicines/index.php" class="nav-item"><span class="nav-icon" style="background:#FFEBEE;"><i data-lucide="pill" style="width:15px;height:15px;color:#C62828;"></i></span>Medicines</a>
    <a href="../billing/index.php" class="nav-item"><span class="nav-icon" style="background:#E8F5E9;"><i data-lucide="receipt" style="width:15px;height:15px;color:#2E7D32;"></i></span>Billing</a>
    <a href="../inventory/index.php" class="nav-item"><span class="nav-icon" style="background:#FFF3E0;"><i data-lucide="package" style="width:15px;height:15px;color:#E65100;"></i></span>Inventory</a>
    <a href="../suppliers/index.php" class="nav-item"><span class="nav-icon" style="background:#E3F2FD;"><i data-lucide="truck" style="width:15px;height:15px;color:#0288D1;"></i></span>Suppliers</a>
    <a href="index.php" class="nav-item active"><span class="nav-icon" style="background:#F3E5F5;"><i data-lucide="shopping-cart" style="width:15px;height:15px;color:#7B1FA2;"></i></span>Purchases</a>
    <a href="../reports/index.php" class="nav-item"><span class="nav-icon" style="background:#E8EAF6;"><i data-lucide="file-text" style="width:15px;height:15px;color:#3949AB;"></i></span>Reports</a>
  </div>
  <div class="section-label">System</div>
  <div style="display:flex;flex-direction:column;gap:2px;margin-bottom:12px;margin-top:4px;">
    <a href="../settings/index.php" class="nav-item"><span class="nav-icon" style="background:#F5F5F7;"><i data-lucide="settings" style="width:15px;height:15px;color:#6E6E73;"></i></span>Settings</a>
    <a href="../backup/export.php" class="nav-item"><span class="nav-icon" style="background:#E3F2FD;"><i data-lucide="download-cloud" style="width:15px;height:15px;color:#0288D1;"></i></span>Backup</a>
  </div>
  <div style="margin-top:auto;padding-top:12px;border-top:1px solid rgba(0,0,0,0.07);">
    <div style="display:flex;align-items:center;gap:9px;padding:7px 6px;border-radius:12px;transition:background .18s;" onmouseover="this.style.background='rgba(0,0,0,0.04)'" onmouseout="this.style.background='transparent'">
      <div style="width:32px;height:32px;background:#0071E3;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700;flex-shrink:0;"><?php echo strtoupper(substr($_SESSION['username'],0,2)); ?></div>
      <div style="flex:1;min-width:0;"><div style="font-size:12.5px;font-weight:600;color:#1D1D1F;"><?php echo htmlspecialchars($_SESSION['username']); ?></div><div style="font-size:10.5px;color:#6E6E73;">Administrator</div></div>
      <a href="../logout.php" style="font-size:11px;color:#C62828;font-weight:600;background:#FFEBEE;padding:3px 8px;border-radius:7px;">Logout</a>
    </div>
  </div>
</nav>

<div style="margin-left:232px;flex:1;overflow-y:auto;min-height:100vh;">
<main style="padding:28px 30px;max-width:1280px;">

  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:26px;" class="anim d1">
    <div>
      <p style="font-size:13px;color:#6E6E73;margin-bottom:3px;"><?php echo date('l, d M Y'); ?></p>
      <h1 style="font-size:26px;font-weight:700;letter-spacing:-.6px;color:#1D1D1F;">Purchase History</h1>
    </div>
    <a href="add.php" class="btn-purple"><i data-lucide="plus" style="width:14px;height:14px;"></i> Record New Purchase</a>
  </div>

  <?php if(isset($_GET['msg'])): ?>
  <div style="background:#E8F5E9;border:1px solid #C8E6C9;border-radius:12px;padding:12px 18px;margin-bottom:18px;display:flex;align-items:center;gap:9px;font-size:13px;font-weight:500;color:#2E7D32;" class="anim d1">
    <i data-lucide="check-circle" style="width:15px;height:15px;flex-shrink:0;"></i> Purchase recorded successfully.
  </div>
  <?php endif; ?>

  <div class="card anim d2" style="overflow:hidden;margin-bottom:30px;">
    <div style="padding:16px 20px 12px;border-bottom:1px solid rgba(0,0,0,0.06);">
      <div style="font-size:14.5px;font-weight:700;color:#1D1D1F;">All Purchase Records</div>
      <div style="font-size:11.5px;color:#6E6E73;margin-top:1px;"><?php echo mysqli_num_rows($result); ?> records total</div>
    </div>
    <div style="overflow-x:auto;">
      <table class="data-table">
        <thead><tr><th>#</th><th>Date</th><th>Supplier</th><th>Medicine</th><th>Quantity</th><th>Unit Price</th><th>Total Amount</th></tr></thead>
        <tbody>
          <?php if(mysqli_num_rows($result)>0): ?>
            <?php while($row=mysqli_fetch_assoc($result)): ?>
            <tr>
              <td style="font-family:'DM Mono',monospace;font-size:12px;color:#6E6E73;">#<?php echo $row['id']; ?></td>
              <td style="font-family:'DM Mono',monospace;font-size:12px;"><?php echo date('d-m-Y',strtotime($row['purchase_date'])); ?></td>
              <td>
                <div style="display:flex;align-items:center;gap:8px;">
                  <div style="width:28px;height:28px;border-radius:50%;background:#E3F2FD;display:flex;align-items:center;justify-content:center;color:#0288D1;font-size:11px;font-weight:700;flex-shrink:0;"><?php echo strtoupper(substr($row['supplier_name'],0,1)); ?></div>
                  <span style="font-weight:500;"><?php echo htmlspecialchars($row['supplier_name']); ?></span>
                </div>
              </td>
              <td style="font-weight:500;"><?php echo htmlspecialchars($row['medicine_name']); ?></td>
              <td><span style="background:#F3E5F5;color:#7B1FA2;font-size:12px;font-weight:600;padding:3px 9px;border-radius:20px;"><?php echo $row['quantity']; ?> units</span></td>
              <td style="font-family:'DM Mono',monospace;font-size:12px;color:#6E6E73;">₹<?php echo number_format($row['purchase_price'],2); ?></td>
              <td style="font-weight:700;">₹<?php echo number_format($row['total_amount'],2); ?></td>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="7" style="text-align:center;padding:48px;color:#6E6E73;font-size:13px;">No purchase records found</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</div>
<script>lucide.createIcons();</script>
</body>
</html>