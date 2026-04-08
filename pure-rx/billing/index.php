<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$today  = date('Y-m-d');
$query  = "SELECT b.*, COUNT(bi.id) as items_count FROM bills b LEFT JOIN bill_items bi ON b.id = bi.bill_id WHERE b.bill_date='$today' GROUP BY b.id ORDER BY b.id DESC";
$result = mysqli_query($conn, $query);

$sum_res     = mysqli_query($conn, "SELECT SUM(net_amount) as total, SUM(discount) as disc FROM bills WHERE bill_date='$today'");
$sum_row     = mysqli_fetch_assoc($sum_res);
$total_bills = mysqli_num_rows($result);
$today_total = $sum_row['total'] ?? 0;
$today_disc  = $sum_row['disc'] ?? 0;
$cash_count  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM bills WHERE bill_date='$today' AND payment_method='Cash'"))['c'];
$settings    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings WHERE id=1"));
mysqli_data_seek($result, 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Billing — <?php echo date('d M Y'); ?></title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',system-ui,sans-serif;background:#F5F5F7;color:#1D1D1F;display:flex;min-height:100vh;}
a{text-decoration:none;color:inherit;}
.glass-sidebar{background:rgba(255,255,255,0.82);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);border-right:1px solid rgba(0,0,0,0.07);}
.nav-item{display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:12px;color:#6E6E73;font-size:13.5px;font-weight:500;transition:all .18s;width:100%;text-align:left;border:none;background:none;text-decoration:none;}
.nav-item:hover{background:rgba(0,0,0,0.05);color:#1D1D1F;}
.nav-item.active{background:#E8F5E9;color:#2E7D32;font-weight:600;}
.nav-icon{width:30px;height:30px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.section-label{font-size:10px;font-weight:600;color:#6E6E73;letter-spacing:.8px;text-transform:uppercase;padding:0 6px;margin-bottom:4px;}
.card{background:#fff;border:1px solid rgba(0,0,0,0.06);border-radius:18px;box-shadow:0 1px 8px rgba(0,0,0,0.04);}
.card-hover{transition:box-shadow .2s,transform .2s;}
.card-hover:hover{box-shadow:0 6px 24px rgba(0,0,0,0.09);transform:translateY(-2px);}
.badge{padding:3px 10px;border-radius:999px;font-size:11.5px;font-weight:600;display:inline-block;}
.badge-green{background:#E8F5E9;color:#2E7D32;}
.badge-blue{background:#E3F2FD;color:#0071E3;}
.badge-amber{background:#FFF8E1;color:#B45309;}
.badge-purple{background:#F3E5F5;color:#7B1FA2;}
.btn-primary{background:#0071E3;color:#fff;border:none;border-radius:10px;font-weight:600;font-size:13px;padding:9px 16px;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:background .18s;font-family:inherit;text-decoration:none;}
.btn-primary:hover{background:#005CC8;}
.btn-green{background:#2E7D32;color:#fff;border:none;border-radius:10px;font-weight:600;font-size:13px;padding:9px 16px;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:background .18s;font-family:inherit;text-decoration:none;}
.btn-green:hover{background:#1B5E20;}
.btn-ghost{background:#F5F5F7;color:#1D1D1F;border:1px solid rgba(0,0,0,0.08);border-radius:10px;font-weight:600;font-size:12px;padding:6px 12px;cursor:pointer;display:inline-flex;align-items:center;gap:5px;transition:background .18s;font-family:inherit;text-decoration:none;}
.btn-ghost:hover{background:#ECECF1;}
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
    <a href="index.php" class="nav-item active"><span class="nav-icon" style="background:#E8F5E9;"><i data-lucide="receipt" style="width:15px;height:15px;color:#2E7D32;"></i></span>Billing</a>
    <a href="../inventory/index.php" class="nav-item"><span class="nav-icon" style="background:#FFF3E0;"><i data-lucide="package" style="width:15px;height:15px;color:#E65100;"></i></span>Inventory</a>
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
      <div style="width:32px;height:32px;background:#0071E3;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700;flex-shrink:0;"><?php echo strtoupper(substr($_SESSION['username']??'AD',0,2)); ?></div>
      <div style="flex:1;min-width:0;"><div style="font-size:12.5px;font-weight:600;color:#1D1D1F;"><?php echo htmlspecialchars($_SESSION['username']??'Admin'); ?></div><div style="font-size:10.5px;color:#6E6E73;">Administrator</div></div>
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
      <p style="font-size:13px;color:#6E6E73;margin-bottom:3px;">Today · <?php echo date('l, d M Y'); ?></p>
      <h1 style="font-size:26px;font-weight:700;letter-spacing:-.6px;color:#1D1D1F;">Billing</h1>
    </div>
    <div style="display:flex;align-items:center;gap:10px;">
      <div class="search-wrap">
        <i data-lucide="search" style="width:14px;height:14px;color:#6E6E73;flex-shrink:0;"></i>
        <input type="text" placeholder="Search bills…" id="searchInput" oninput="filterTable()">
      </div>
      <a href="create.php" class="btn-green">
        <i data-lucide="plus" style="width:14px;height:14px;"></i> Create New Bill
      </a>
    </div>
  </div>

  <!-- Summary cards -->
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;">
    <div class="card card-hover anim d1" style="padding:18px 20px;display:flex;align-items:center;gap:13px;">
      <div style="width:40px;height:40px;border-radius:11px;background:#E3F2FD;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i data-lucide="receipt" style="width:19px;height:19px;color:#0071E3;"></i>
      </div>
      <div>
        <div style="font-size:10.5px;color:#6E6E73;font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;">Total Bills</div>
        <div style="font-size:26px;font-weight:700;letter-spacing:-.8px;color:#1D1D1F;line-height:1;"><?php echo $total_bills; ?></div>
      </div>
    </div>
    <div class="card card-hover anim d2" style="padding:18px 20px;display:flex;align-items:center;gap:13px;">
      <div style="width:40px;height:40px;border-radius:11px;background:#E8F5E9;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i data-lucide="indian-rupee" style="width:19px;height:19px;color:#2E7D32;"></i>
      </div>
      <div>
        <div style="font-size:10.5px;color:#6E6E73;font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;">Today Revenue</div>
        <div style="font-size:22px;font-weight:700;letter-spacing:-.6px;color:#1D1D1F;line-height:1;">₹<?php echo number_format($today_total,2); ?></div>
      </div>
    </div>
    <div class="card card-hover anim d3" style="padding:18px 20px;display:flex;align-items:center;gap:13px;">
      <div style="width:40px;height:40px;border-radius:11px;background:#FFF3E0;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i data-lucide="tag" style="width:19px;height:19px;color:#E65100;"></i>
      </div>
      <div>
        <div style="font-size:10.5px;color:#6E6E73;font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;">Discount Given</div>
        <div style="font-size:22px;font-weight:700;letter-spacing:-.6px;color:#1D1D1F;line-height:1;">₹<?php echo number_format($today_disc,2); ?></div>
      </div>
    </div>
    <div class="card card-hover anim d4" style="padding:18px 20px;display:flex;align-items:center;gap:13px;">
      <div style="width:40px;height:40px;border-radius:11px;background:#F3E5F5;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i data-lucide="banknote" style="width:19px;height:19px;color:#7B1FA2;"></i>
      </div>
      <div>
        <div style="font-size:10.5px;color:#6E6E73;font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;">Cash Bills</div>
        <div style="font-size:26px;font-weight:700;letter-spacing:-.8px;color:#1D1D1F;line-height:1;"><?php echo $cash_count; ?></div>
      </div>
    </div>
  </div>

  <!-- Bills Table -->
  <div class="card anim d3" style="overflow:hidden;">
    <div style="padding:16px 20px 12px;border-bottom:1px solid rgba(0,0,0,0.06);">
      <div style="font-size:14.5px;font-weight:700;color:#1D1D1F;">Today's Bills</div>
      <div style="font-size:11.5px;color:#6E6E73;margin-top:1px;"><?php echo date('d-m-Y'); ?> · <?php echo $total_bills; ?> bill(s)</div>
    </div>
    <div style="overflow-x:auto;">
      <table class="data-table" id="billsTable">
        <thead>
          <tr><th>Bill No</th><th>Customer</th><th>Items</th><th>Total</th><th>Discount</th><th>Net Amount</th><th>Payment</th><th>Time</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td style="font-family:'DM Mono',monospace;font-size:12px;color:#0071E3;font-weight:500;"><?php echo htmlspecialchars($row['bill_no']); ?></td>
              <td>
                <div style="display:flex;align-items:center;gap:8px;">
                  <div style="width:28px;height:28px;border-radius:50%;background:#0071E3;display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;font-weight:700;flex-shrink:0;"><?php echo strtoupper(substr($row['customer_name'],0,1)); ?></div>
                  <span style="font-weight:500;"><?php echo htmlspecialchars($row['customer_name']); ?></span>
                </div>
              </td>
              <td><span class="badge badge-blue"><?php echo $row['items_count']; ?></span></td>
              <td style="color:#6E6E73;">₹<?php echo number_format($row['total_amount'],2); ?></td>
              <td>
                <?php if($row['discount'] > 0): ?>
                  <span class="badge badge-amber">-₹<?php echo number_format($row['discount'],2); ?></span>
                <?php else: ?>
                  <span style="color:#C7C7CC;font-size:12px;">—</span>
                <?php endif; ?>
              </td>
              <td style="font-weight:700;font-size:14px;">₹<?php echo number_format($row['net_amount'],2); ?></td>
              <td>
                <?php
                $m = $row['payment_method'];
                $chips = ['Cash'=>'badge-green','Card'=>'badge-blue','UPI'=>'badge-purple'];
                $cls = $chips[$m] ?? 'badge';
                ?>
                <span class="badge <?php echo $cls; ?>">● <?php echo $m; ?></span>
              </td>
              <td style="font-family:'DM Mono',monospace;font-size:12px;color:#6E6E73;"><?php echo date('h:i A',strtotime($row['created_at'])); ?></td>
              <td>
                <a href="print.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn-ghost">
                  <i data-lucide="printer" style="width:12px;height:12px;"></i> Print
                </a>
              </td>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="9" style="text-align:center;padding:52px 20px;">
                <div style="display:flex;flex-direction:column;align-items:center;gap:10px;">
                  <div style="width:48px;height:48px;border-radius:14px;background:#E8F5E9;display:flex;align-items:center;justify-content:center;">
                    <i data-lucide="receipt" style="width:22px;height:22px;color:#2E7D32;"></i>
                  </div>
                  <div style="font-size:15px;font-weight:600;color:#1D1D1F;">No bills today</div>
                  <div style="font-size:13px;color:#6E6E73;">Create your first bill for today</div>
                  <a href="create.php" class="btn-green" style="margin-top:4px;">
                    <i data-lucide="plus" style="width:14px;height:14px;"></i> Create New Bill
                  </a>
                </div>
              </td>
            </tr>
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
  document.querySelectorAll('#billsTable tbody tr').forEach(function(r){r.style.display=r.textContent.toLowerCase().includes(v)?'':'none';});
}
</script>
</body>
</html>