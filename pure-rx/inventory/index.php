<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$filter = isset($_GET['filter']) ? $_GET['filter'] : '';
$where  = "";
if($filter=='lowstock')  $where="WHERE stock_quantity <= min_stock_level";
elseif($filter=='expiring') $where="WHERE expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
elseif($filter=='expired')  $where="WHERE expiry_date < CURDATE()";

$query  = "SELECT * FROM medicines $where ORDER BY CASE WHEN expiry_date < CURDATE() THEN 1 WHEN expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) THEN 2 ELSE 3 END, expiry_date ASC";
$result = mysqli_query($conn, $query);

$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total, SUM(stock_quantity) as total_qty, SUM(purchase_price * stock_quantity) as total_value FROM medicines"));
$settings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM settings WHERE id=1"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventory — <?php echo htmlspecialchars($settings['shop_name']); ?></title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',system-ui,sans-serif;background:#F5F5F7;color:#1D1D1F;display:flex;min-height:100vh;}
a{text-decoration:none;color:inherit;}
.glass-sidebar{background:rgba(255,255,255,0.82);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);border-right:1px solid rgba(0,0,0,0.07);}
.nav-item{display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:12px;color:#6E6E73;font-size:13.5px;font-weight:500;transition:all .18s;width:100%;text-align:left;border:none;background:none;text-decoration:none;}
.nav-item:hover{background:rgba(0,0,0,0.05);color:#1D1D1F;}
.nav-item.active{background:#FFF3E0;color:#E65100;font-weight:600;}
.nav-icon{width:30px;height:30px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.section-label{font-size:10px;font-weight:600;color:#6E6E73;letter-spacing:.8px;text-transform:uppercase;padding:0 6px;margin-bottom:4px;}
.card{background:#fff;border:1px solid rgba(0,0,0,0.06);border-radius:18px;box-shadow:0 1px 8px rgba(0,0,0,0.04);}
.card-hover{transition:box-shadow .2s,transform .2s;}
.card-hover:hover{box-shadow:0 6px 24px rgba(0,0,0,0.09);transform:translateY(-2px);}
.badge{padding:3px 10px;border-radius:999px;font-size:11.5px;font-weight:600;display:inline-block;}
.badge-green{background:#E8F5E9;color:#2E7D32;}
.badge-amber{background:#FFF8E1;color:#B45309;}
.badge-red{background:#FFEBEE;color:#C62828;}
.badge-blue{background:#E3F2FD;color:#0071E3;}
.filter-btn{display:inline-flex;align-items:center;gap:7px;padding:8px 16px;border-radius:10px;font-size:13px;font-weight:600;text-decoration:none;transition:all .18s;border:1.5px solid rgba(0,0,0,0.08);background:#fff;color:#6E6E73;}
.filter-btn:hover{background:#F5F5F7;}
.filter-btn.active{border-color:transparent;}
.btn-edit{background:#E3F2FD;color:#0071E3;border:none;border-radius:10px;font-weight:600;font-size:12px;padding:5px 11px;cursor:pointer;display:inline-flex;align-items:center;gap:5px;transition:background .18s;font-family:inherit;text-decoration:none;}
.btn-edit:hover{background:#BBDEFB;}
.data-table{width:100%;border-collapse:collapse;font-size:13.5px;}
.data-table thead th{padding:10px 20px;font-size:11px;font-weight:600;color:#6E6E73;text-transform:uppercase;letter-spacing:.6px;text-align:left;background:#FAFAFA;border-bottom:1px solid rgba(0,0,0,0.06);}
.data-table tbody tr{border-bottom:1px solid rgba(0,0,0,0.04);transition:background .12s;}
.data-table tbody tr:hover{background:#F9FAFB;}
.data-table tbody td{padding:12px 20px;}
.data-table tbody tr:last-child{border-bottom:none;}
.search-wrap{display:flex;align-items:center;gap:8px;background:#fff;border:1.5px solid rgba(0,0,0,0.08);border-radius:10px;padding:8px 13px;width:220px;}
.search-wrap input{border:none;background:none;font-family:inherit;font-size:13px;color:#1D1D1F;width:100%;outline:none;}
@keyframes fadeUp{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
.anim{animation:fadeUp .35s ease both;}
.d1{animation-delay:.05s}.d2{animation-delay:.10s}.d3{animation-delay:.15s}.d4{animation-delay:.20s}
::-webkit-scrollbar{width:4px;} ::-webkit-scrollbar-thumb{background:rgba(0,0,0,0.12);border-radius:10px;}
</style>
</head>
<body>

<!-- ═══ SIDEBAR ═══ -->
<nav class="glass-sidebar" style="width:232px;height:100vh;position:fixed;top:0;left:0;display:flex;flex-direction:column;padding:22px 12px;z-index:100;overflow-y:auto;flex-shrink:0;">
  <div style="display:flex;align-items:center;gap:10px;padding:4px 6px;margin-bottom:24px;">
    <div style="width:36px;height:36px;border-radius:10px;background:#0071E3;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
      <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M12 2v8H4a1 1 0 00-1 1v2a1 1 0 001 1h8v8h2a1 1 0 001-1v-8h8v-2a1 1 0 00-1-1h-8V2h-2a1 1 0 00-1 1z" fill="#fff"/></svg>
    </div>
    <div>
      <div style="font-size:15px;font-weight:700;color:#1D1D1F;letter-spacing:-.3px;"><?php echo htmlspecialchars($settings['shop_name']); ?></div>
      <div style="font-size:11px;color:#6E6E73;">Admin Dashboard</div>
    </div>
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
    <a href="index.php" class="nav-item active"><span class="nav-icon" style="background:#FFF3E0;"><i data-lucide="package" style="width:15px;height:15px;color:#E65100;"></i></span>Inventory</a>
    <a href="../suppliers/index.php" class="nav-item"><span class="nav-icon" style="background:#E3F2FD;"><i data-lucide="truck" style="width:15px;height:15px;color:#0288D1;"></i></span>Suppliers</a>
    <a href="../purchases/index.php" class="nav-item"><span class="nav-icon" style="background:#F3E5F5;"><i data-lucide="shopping-cart" style="width:15px;height:15px;color:#7B1FA2;"></i></span>Purchases</a>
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

<!-- ═══ MAIN ═══ -->
<div style="margin-left:232px;flex:1;overflow-y:auto;min-height:100vh;">
<main style="padding:28px 30px;max-width:1280px;">

  <!-- Topbar -->
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:26px;" class="anim d1">
    <div>
      <p style="font-size:13px;color:#6E6E73;margin-bottom:3px;"><?php echo date('l, d M Y'); ?></p>
      <h1 style="font-size:26px;font-weight:700;letter-spacing:-.6px;color:#1D1D1F;">Inventory Management</h1>
    </div>
    <div class="search-wrap">
      <i data-lucide="search" style="width:14px;height:14px;color:#6E6E73;flex-shrink:0;"></i>
      <input type="text" placeholder="Search inventory…" id="searchInput" oninput="filterTable()">
    </div>
  </div>

  <!-- Summary Cards -->
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:20px;">
    <div class="card card-hover anim d1" style="padding:18px 20px;display:flex;align-items:center;gap:14px;">
      <div style="width:42px;height:42px;border-radius:11px;background:#E3F2FD;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i data-lucide="pill" style="width:20px;height:20px;color:#0071E3;"></i></div>
      <div><div style="font-size:11px;color:#6E6E73;font-weight:500;margin-bottom:2px;">Total Items</div><div style="font-size:26px;font-weight:700;letter-spacing:-.8px;color:#0071E3;line-height:1;"><?php echo $total['total']; ?></div></div>
    </div>
    <div class="card card-hover anim d2" style="padding:18px 20px;display:flex;align-items:center;gap:14px;">
      <div style="width:42px;height:42px;border-radius:11px;background:#E8F5E9;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i data-lucide="package" style="width:20px;height:20px;color:#2E7D32;"></i></div>
      <div><div style="font-size:11px;color:#6E6E73;font-weight:500;margin-bottom:2px;">Total Quantity</div><div style="font-size:26px;font-weight:700;letter-spacing:-.8px;color:#2E7D32;line-height:1;"><?php echo number_format($total['total_qty']); ?></div></div>
    </div>
    <div class="card card-hover anim d3" style="padding:18px 20px;display:flex;align-items:center;gap:14px;">
      <div style="width:42px;height:42px;border-radius:11px;background:#F3E5F5;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i data-lucide="indian-rupee" style="width:20px;height:20px;color:#7B1FA2;"></i></div>
      <div><div style="font-size:11px;color:#6E6E73;font-weight:500;margin-bottom:2px;">Stock Value</div><div style="font-size:24px;font-weight:700;letter-spacing:-.6px;color:#7B1FA2;line-height:1;">₹<?php echo number_format($total['total_value'],0); ?></div></div>
    </div>
  </div>

  <!-- Filter Buttons -->
  <div style="display:flex;align-items:center;gap:8px;margin-bottom:18px;flex-wrap:wrap;" class="anim d2">
    <?php
    $filters = [
      ['','All Stock','package','#0071E3','#E3F2FD'],
      ['lowstock','Low Stock','alert-triangle','#E65100','#FFF3E0'],
      ['expiring','Expiring Soon','clock','#B45309','#FFF8E1'],
      ['expired','Expired','x-circle','#C62828','#FFEBEE'],
    ];
    foreach($filters as $f):
      $isActive = $filter === $f[0];
    ?>
    <a href="?filter=<?php echo $f[0]; ?>" class="filter-btn <?php echo $isActive?'active':''; ?>"
       style="<?php echo $isActive?"background:{$f[4]};color:{$f[3]};border-color:{$f[4]};":""; ?>">
      <i data-lucide="<?php echo $f[2]; ?>" style="width:13px;height:13px;color:<?php echo $isActive?$f[3]:'#6E6E73'; ?>;"></i>
      <?php echo $f[1]; ?>
    </a>
    <?php endforeach; ?>
  </div>

  <!-- Table -->
  <div class="card anim d3" style="overflow:hidden;margin-bottom:30px;">
    <div style="padding:16px 20px 12px;border-bottom:1px solid rgba(0,0,0,0.06);">
      <div style="font-size:14.5px;font-weight:700;color:#1D1D1F;">
        <?php if($filter=='lowstock') echo 'Low Stock Items'; elseif($filter=='expiring') echo 'Expiring Soon (30 days)'; elseif($filter=='expired') echo 'Expired Medicines'; else echo 'All Inventory'; ?>
      </div>
      <div style="font-size:11.5px;color:#6E6E73;margin-top:1px;"><?php echo mysqli_num_rows($result); ?> item(s) found</div>
    </div>
    <div style="overflow-x:auto;">
      <table class="data-table" id="invTable">
        <thead>
          <tr><th>Medicine Name</th><th>Batch No</th><th>Stock</th><th>Min Level</th><th>Buy Price</th><th>Sell Price</th><th>Expiry</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row=mysqli_fetch_assoc($result)):
              if(strtotime($row['expiry_date'])<time()){$status='Expired';$cls='badge-red';}
              elseif(strtotime($row['expiry_date'])<strtotime('+30 days')){$status='Expiring Soon';$cls='badge-amber';}
              elseif($row['stock_quantity']<=$row['min_stock_level']){$status='Low Stock';$cls='badge-red';}
              else{$status='Good';$cls='badge-green';}
            ?>
            <tr>
              <td style="font-weight:600;"><?php echo htmlspecialchars($row['medicine_name']); ?></td>
              <td style="font-family:'DM Mono',monospace;font-size:12px;color:#6E6E73;"><?php echo htmlspecialchars($row['batch_no']); ?></td>
              <td><span style="font-weight:700;color:<?php echo $row['stock_quantity']<=$row['min_stock_level']?'#C62828':'#1D1D1F'; ?>;"><?php echo $row['stock_quantity']; ?></span></td>
              <td style="color:#6E6E73;"><?php echo $row['min_stock_level']; ?></td>
              <td style="font-family:'DM Mono',monospace;font-size:12px;color:#6E6E73;">₹<?php echo number_format($row['purchase_price'],2); ?></td>
              <td style="font-weight:600;">₹<?php echo number_format($row['selling_price'],2); ?></td>
              <td>
                <span class="badge <?php echo $cls; ?>" style="font-family:'DM Mono',monospace;font-size:11px;"><?php echo date('d-m-Y',strtotime($row['expiry_date'])); ?></span>
              </td>
              <td><span class="badge <?php echo $cls; ?>"><?php echo $status; ?></span></td>
              <td>
                <a href="../medicines/edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">
                  <i data-lucide="pencil" style="width:11px;height:11px;"></i> Edit
                </a>
              </td>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="9" style="text-align:center;padding:48px;color:#6E6E73;font-size:13px;">No inventory items found for this filter</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</div>
<script>
lucide.createIcons();
function filterTable(){
  var v=document.getElementById('searchInput').value.toLowerCase();
  document.querySelectorAll('#invTable tbody tr').forEach(function(r){r.style.display=r.textContent.toLowerCase().includes(v)?'':'none';});
}
</script>
</body>
</html>