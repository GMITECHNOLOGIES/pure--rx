<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$total_medicines = getTotalMedicines();
$today_sales     = getTodaySales();
$week_sales      = getWeekSales();
$month_sales     = getMonthSales();
$low_stock       = getLowStockCount();
$expiring        = getExpiringCount();
$expired         = getExpiredCount();

$bills_result     = mysqli_query($conn, "SELECT * FROM bills ORDER BY id DESC LIMIT 5");
$low_stock_result = mysqli_query($conn, "SELECT * FROM medicines WHERE stock_quantity <= min_stock_level ORDER BY stock_quantity ASC LIMIT 5");
$expiring_result  = mysqli_query($conn, "SELECT * FROM medicines WHERE expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) ORDER BY expiry_date ASC LIMIT 5");
$settings         = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings WHERE id=1"));
?>
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($settings['shop_name']); ?> — Dashboard</title>
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
<style>
*{box-sizing:border-box;}
html,body{height:100%;margin:0;}
body{font-family:'DM Sans',system-ui,sans-serif;background:#F5F5F7;color:#1D1D1F;}
a{text-decoration:none;}

/* Sidebar */
.glass-sidebar{background:rgba(255,255,255,0.82);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);border-right:1px solid rgba(0,0,0,0.07);}
.nav-item{display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:12px;color:#6E6E73;font-size:13.5px;font-weight:500;transition:all .18s;cursor:pointer;width:100%;text-align:left;border:none;background:none;text-decoration:none;}
.nav-item:hover{background:rgba(0,113,227,0.06);color:#1D1D1F;}
.nav-item.active{background:#E3F2FD;color:#0071E3;font-weight:600;}
.nav-icon{width:30px;height:30px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}

/* Cards */
.card{background:#fff;border:1px solid rgba(0,0,0,0.06);border-radius:18px;box-shadow:0 1px 8px rgba(0,0,0,0.04);}
.card-hover{transition:box-shadow .2s,transform .2s;}
.card-hover:hover{box-shadow:0 6px 24px rgba(0,0,0,0.09);transform:translateY(-2px);}

/* Badges */
.badge{padding:3px 10px;border-radius:999px;font-size:11.5px;font-weight:600;display:inline-block;}
.badge-green{background:#E8F5E9;color:#2E7D32;}
.badge-amber{background:#FFF8E1;color:#B45309;}
.badge-red{background:#FFEBEE;color:#C62828;}
.badge-blue{background:#E3F2FD;color:#0071E3;}

/* Buttons */
.btn-primary{background:#0071E3;color:#fff;border:none;border-radius:10px;font-weight:600;font-size:13px;padding:9px 18px;cursor:pointer;display:inline-flex;align-items:center;gap:7px;transition:background .18s,box-shadow .18s;font-family:inherit;}
.btn-primary:hover{background:#005CC8;box-shadow:0 4px 14px rgba(0,113,227,0.28);}
.btn-ghost{background:#F5F5F7;color:#1D1D1F;border:1px solid rgba(0,0,0,0.08);border-radius:10px;font-weight:600;font-size:13px;padding:9px 18px;cursor:pointer;display:inline-flex;align-items:center;gap:7px;transition:background .18s;font-family:inherit;}
.btn-ghost:hover{background:#ECECF1;}

/* Table */
.data-table{width:100%;border-collapse:collapse;font-size:13.5px;}
.data-table thead th{padding:10px 20px;font-size:11px;font-weight:600;color:#6E6E73;text-transform:uppercase;letter-spacing:.6px;text-align:left;background:#FAFAFA;border-bottom:1px solid rgba(0,0,0,0.06);}
.data-table tbody tr{border-bottom:1px solid rgba(0,0,0,0.04);transition:background .12s;}
.data-table tbody tr:hover{background:#F9FAFB;}
.data-table tbody td{padding:12px 20px;color:#1D1D1F;}
.data-table tbody tr:last-child{border-bottom:none;}

/* Section label */
.section-label{font-size:10px;font-weight:600;color:#6E6E73;letter-spacing:.8px;text-transform:uppercase;padding:0 6px;margin-bottom:4px;}

/* Metric big */
.metric-val{font-size:30px;font-weight:700;letter-spacing:-1px;color:#1D1D1F;line-height:1.1;}

/* Animations */
@keyframes fadeUp{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
.anim{animation:fadeUp .38s ease both;}
.d1{animation-delay:.05s}.d2{animation-delay:.10s}.d3{animation-delay:.15s}.d4{animation-delay:.20s}.d5{animation-delay:.25s}

/* Scrollbar */
::-webkit-scrollbar{width:4px;height:4px;}
::-webkit-scrollbar-thumb{background:rgba(0,0,0,0.12);border-radius:10px;}
</style>
</head>
<body style="display:flex;height:100%;overflow:hidden;">

<!-- ═══ SIDEBAR ═══ -->
<nav class="glass-sidebar" style="width:232px;height:100vh;position:fixed;top:0;left:0;display:flex;flex-direction:column;padding:22px 12px;z-index:100;overflow-y:auto;flex-shrink:0;">

  <!-- Brand -->
  <div style="display:flex;align-items:center;gap:10px;padding:4px 6px;margin-bottom:24px;">
    <div style="width:36px;height:36px;border-radius:10px;background:#0071E3;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
      <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M12 2v8H4a1 1 0 00-1 1v2a1 1 0 001 1h8v8h2a1 1 0 001-1v-8h8v-2a1 1 0 00-1-1h-8V2h-2a1 1 0 00-1 1z" fill="#fff"/></svg>
    </div>
    <div>
      <div style="font-size:15px;font-weight:700;color:#1D1D1F;letter-spacing:-.3px;"><?php echo htmlspecialchars($settings['shop_name']); ?></div>
      <div style="font-size:11px;color:#6E6E73;">Admin Dashboard</div>
    </div>
  </div>

  <!-- Overview -->
  <div class="section-label">Overview</div>
  <div style="display:flex;flex-direction:column;gap:2px;margin-bottom:12px;margin-top:4px;">
    <a href="../dashboard/index.php" class="nav-item active">
      <span class="nav-icon" style="background:#E3F2FD;"><i data-lucide="layout-dashboard" style="width:15px;height:15px;color:#0071E3;"></i></span>Dashboard
    </a>
    <a href="../reports/analytics.php" class="nav-item">
      <span class="nav-icon" style="background:#F3E5F5;"><i data-lucide="bar-chart-3" style="width:15px;height:15px;color:#7B1FA2;"></i></span>Analytics
    </a>
  </div>

  <!-- Management -->
  <div class="section-label">Management</div>
  <div style="display:flex;flex-direction:column;gap:2px;margin-bottom:12px;margin-top:4px;">
    <a href="../medicines/index.php" class="nav-item">
      <span class="nav-icon" style="background:#FFEBEE;"><i data-lucide="pill" style="width:15px;height:15px;color:#C62828;"></i></span>Medicines
    </a>
    <a href="../billing/index.php" class="nav-item">
      <span class="nav-icon" style="background:#E8F5E9;"><i data-lucide="receipt" style="width:15px;height:15px;color:#2E7D32;"></i></span>Billing
    </a>
    <a href="../inventory/index.php" class="nav-item">
      <span class="nav-icon" style="background:#FFF3E0;"><i data-lucide="package" style="width:15px;height:15px;color:#E65100;"></i></span>Inventory
    </a>
    <a href="../suppliers/index.php" class="nav-item">
      <span class="nav-icon" style="background:#E3F2FD;"><i data-lucide="truck" style="width:15px;height:15px;color:#0288D1;"></i></span>Suppliers
    </a>
    <a href="../purchases/index.php" class="nav-item">
      <span class="nav-icon" style="background:#F3E5F5;"><i data-lucide="shopping-cart" style="width:15px;height:15px;color:#7B1FA2;"></i></span>Purchases
    </a>
    <!-- <a href="../reports/analytics.php" class="nav-item">
      <span class="nav-icon" style="background:#E8EAF6;"><i data-lucide="file-text" style="width:15px;height:15px;color:#3949AB;"></i></span>Reports
    </a> -->
  </div>

  <!-- System -->
  <div class="section-label">System</div>
  <div style="display:flex;flex-direction:column;gap:2px;margin-bottom:12px;margin-top:4px;">
    <a href="../settings/index.php" class="nav-item">
      <span class="nav-icon" style="background:#F5F5F7;"><i data-lucide="settings" style="width:15px;height:15px;color:#6E6E73;"></i></span>Settings
    </a>
    <a href="../backup/export.php" class="nav-item">
      <span class="nav-icon" style="background:#E3F2FD;"><i data-lucide="download-cloud" style="width:15px;height:15px;color:#0288D1;"></i></span>Backup
    </a>
  </div>

  <!-- User -->
  <div style="margin-top:auto;padding-top:12px;border-top:1px solid rgba(0,0,0,0.07);">
    <div style="display:flex;align-items:center;gap:9px;padding:7px 6px;border-radius:12px;cursor:pointer;transition:background .18s;" onmouseover="this.style.background='rgba(0,0,0,0.04)'" onmouseout="this.style.background='transparent'">
      <div style="width:32px;height:32px;background:#0071E3;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700;flex-shrink:0;"><?php echo strtoupper(substr($_SESSION['username'],0,2)); ?></div>
      <div style="flex:1;min-width:0;">
        <div style="font-size:12.5px;font-weight:600;color:#1D1D1F;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
        <div style="font-size:10.5px;color:#6E6E73;">Administrator</div>
      </div>
      <a href="../logout.php" style="font-size:11px;color:#C62828;font-weight:600;background:#FFEBEE;padding:3px 8px;border-radius:7px;white-space:nowrap;">Logout</a>
    </div>
  </div>
</nav>

<!-- ═══ MAIN ═══ -->
<div style="margin-left:232px;flex:1;overflow-y:auto;min-height:100vh;">
<main style="padding:28px 30px;max-width:1280px;">

  <!-- Topbar -->
  <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:28px;" class="anim d1">
    <div>
      <p style="font-size:13px;color:#6E6E73;margin-bottom:4px;"><?php echo date('l, d M Y'); ?> · Welcome back 👋</p>
      <h1 style="font-size:26px;font-weight:700;letter-spacing:-.6px;color:#1D1D1F;margin:0;">Dashboard</h1>
    </div>
    <div style="display:flex;align-items:center;gap:10px;">
      <div style="background:#fff;border:1px solid rgba(0,0,0,0.08);border-radius:10px;padding:8px 14px;display:flex;align-items:center;gap:7px;font-size:12px;color:#6E6E73;font-family:'DM Mono',monospace;" id="clk"></div>
      <div style="position:relative;">
        <!-- <button style="width:38px;height:38px;border-radius:10px;background:#fff;border:1px solid rgba(0,0,0,0.08);display:flex;align-items:center;justify-content:center;cursor:pointer;" aria-label="Notifications"> -->
          <!-- <i data-lucide="bell" style="width:17px;height:17px;color:#6E6E73;"></i> -->
        </button>
        <!-- <span style="position:absolute;top:7px;right:7px;width:7px;height:7px;background:#E53935;border-radius:50%;border:2px solid #F5F5F7;"></span> -->
      </div>
    </div>
  </div>

  <!-- KPI: Sales metrics -->
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px;">
    <!-- Total Medicines -->
    <a href="../medicines/index.php" class="card card-hover anim d1" style="padding:20px;display:block;">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
        <div class="nav-icon" style="background:#FFEBEE;width:38px;height:38px;border-radius:10px;"><i data-lucide="pill" style="width:18px;height:18px;color:#C62828;"></i></div>
        <span class="badge badge-blue">All</span>
      </div>
      <div style="font-size:11px;font-weight:600;color:#6E6E73;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px;">Total Medicines</div>
      <div class="metric-val"><?php echo $total_medicines; ?></div>
    </a>
    <!-- Today -->
    <a href="../reports/analytics.php?type=today" class="card card-hover anim d2" style="padding:20px;display:block;">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
        <div class="nav-icon" style="background:#E8F5E9;width:38px;height:38px;border-radius:10px;"><i data-lucide="sun" style="width:18px;height:18px;color:#2E7D32;"></i></div>
        <span class="badge badge-green">▲ 12%</span>
      </div>
      <div style="font-size:11px;font-weight:600;color:#6E6E73;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px;">Today's Sales</div>
      <div class="metric-val">₹<?php echo number_format($today_sales,2); ?></div>
    </a>
    <!-- Week -->
    <a href="../reports/analytics.php?type=week" class="card card-hover anim d3" style="padding:20px;display:block;">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
        <div class="nav-icon" style="background:#FFF3E0;width:38px;height:38px;border-radius:10px;"><i data-lucide="trending-up" style="width:18px;height:18px;color:#E65100;"></i></div>
        <span class="badge badge-amber">Week</span>
      </div>
      <div style="font-size:11px;font-weight:600;color:#6E6E73;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px;">This Week</div>
      <div class="metric-val">₹<?php echo number_format($week_sales,2); ?></div>
    </a>
    <!-- Month -->
    <a href="../reports/analytics.php?type=month" class="card card-hover anim d4" style="padding:20px;display:block;">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
        <div class="nav-icon" style="background:#F3E5F5;width:38px;height:38px;border-radius:10px;"><i data-lucide="calendar" style="width:18px;height:18px;color:#7B1FA2;"></i></div>
        <span style="font-size:11px;font-weight:600;padding:3px 9px;border-radius:999px;background:#F3E5F5;color:#7B1FA2;">Month</span>
      </div>
      <div style="font-size:11px;font-weight:600;color:#6E6E73;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px;">This Month</div>
      <div class="metric-val">₹<?php echo number_format($month_sales,2); ?></div>
    </a>
  </div>

  <!-- Alert mini cards -->
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:22px;">
    <a href="../inventory/index.php?filter=lowstock" class="card card-hover anim d2" style="padding:16px 20px;display:flex;align-items:center;gap:14px;">
      <div style="width:42px;height:42px;border-radius:11px;background:#FFF3E0;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i data-lucide="alert-triangle" style="width:20px;height:20px;color:#E65100;"></i>
      </div>
      <div>
        <div style="font-size:11px;color:#6E6E73;font-weight:500;margin-bottom:2px;">Low Stock Alert</div>
        <div style="font-size:26px;font-weight:700;letter-spacing:-.8px;color:#E65100;line-height:1;"><?php echo $low_stock; ?></div>
      </div>
    </a>
    <a href="../inventory/index.php?filter=expiring" class="card card-hover anim d3" style="padding:16px 20px;display:flex;align-items:center;gap:14px;">
      <div style="width:42px;height:42px;border-radius:11px;background:#E3F2FD;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i data-lucide="clock" style="width:20px;height:20px;color:#0288D1;"></i>
      </div>
      <div>
        <div style="font-size:11px;color:#6E6E73;font-weight:500;margin-bottom:2px;">Expiring Soon</div>
        <div style="font-size:26px;font-weight:700;letter-spacing:-.8px;color:#0288D1;line-height:1;"><?php echo $expiring; ?></div>
      </div>
    </a>
    <a href="../inventory/index.php?filter=expired" class="card card-hover anim d4" style="padding:16px 20px;display:flex;align-items:center;gap:14px;">
      <div style="width:42px;height:42px;border-radius:11px;background:#FFEBEE;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i data-lucide="x-circle" style="width:20px;height:20px;color:#C62828;"></i>
      </div>
      <div>
        <div style="font-size:11px;color:#6E6E73;font-weight:500;margin-bottom:2px;">Expired</div>
        <div style="font-size:26px;font-weight:700;letter-spacing:-.8px;color:#C62828;line-height:1;"><?php echo $expired; ?></div>
      </div>
    </a>
  </div>

  <!-- Tables -->
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px;">

    <!-- Recent Transactions -->
    <div class="card anim d3" style="overflow:hidden;">
      <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px 12px;border-bottom:1px solid rgba(0,0,0,0.06);">
        <div>
          <div style="font-size:14.5px;font-weight:700;color:#1D1D1F;letter-spacing:-.2px;">Recent Transactions</div>
          <div style="font-size:11.5px;color:#6E6E73;margin-top:1px;">Last 5 bills</div>
        </div>
        <a href="../billing/index.php" class="btn-ghost" style="padding:6px 12px;font-size:12px;">View all →</a>
      </div>
      <table class="data-table">
        <thead><tr>
          <th>Bill No</th><th>Customer</th><th>Amount</th><th>Date</th>
        </tr></thead>
        <tbody>
          <?php while($bill = mysqli_fetch_assoc($bills_result)): ?>
          <tr>
            <td style="font-family:'DM Mono',monospace;font-size:12px;color:#0071E3;"><?php echo htmlspecialchars($bill['bill_no']); ?></td>
            <td style="font-weight:500;"><?php echo htmlspecialchars($bill['customer_name']); ?></td>
            <td style="font-weight:600;">₹<?php echo number_format($bill['net_amount'],2); ?></td>
            <td style="font-family:'DM Mono',monospace;font-size:12px;color:#6E6E73;"><?php echo date('d-m-Y',strtotime($bill['bill_date'])); ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <!-- Low Stock Items -->
    <div class="card anim d4" style="overflow:hidden;">
      <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px 12px;border-bottom:1px solid rgba(0,0,0,0.06);">
        <div>
          <div style="font-size:14.5px;font-weight:700;color:#1D1D1F;letter-spacing:-.2px;">Low Stock Items</div>
          <div style="font-size:11.5px;color:#6E6E73;margin-top:1px;">Needs restocking</div>
        </div>
        <a href="../inventory/index.php?filter=lowstock" class="btn-ghost" style="padding:6px 12px;font-size:12px;color:#E65100;background:#FFF3E0;border-color:#FFE0B2;">View all →</a>
      </div>
      <table class="data-table">
        <thead><tr>
          <th>Medicine</th><th>Stock</th><th>Min Level</th><th>Action</th>
        </tr></thead>
        <tbody>
          <?php while($item = mysqli_fetch_assoc($low_stock_result)): ?>
          <tr>
            <td style="font-weight:500;"><?php echo htmlspecialchars($item['medicine_name']); ?></td>
            <td><span class="badge badge-red"><?php echo $item['stock_quantity']; ?></span></td>
            <td style="color:#6E6E73;"><?php echo $item['min_stock_level']; ?></td>
            <td>
              <a href="../purchases/add.php?medicine_id=<?php echo $item['id']; ?>" class="btn-primary" style="padding:5px 11px;font-size:12px;">
                <i data-lucide="plus" style="width:11px;height:11px;"></i> Restock
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Expiring Soon — full width -->
  <div class="card anim d5" style="overflow:hidden;margin-bottom:30px;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px 12px;border-bottom:1px solid rgba(0,0,0,0.06);">
      <div>
        <div style="font-size:14.5px;font-weight:700;color:#1D1D1F;letter-spacing:-.2px;">Expiring Soon <span style="font-size:12px;font-weight:400;color:#6E6E73;">(within 30 days)</span></div>
        <div style="font-size:11.5px;color:#6E6E73;margin-top:1px;">Take action before expiry</div>
      </div>
      <a href="../inventory/index.php?filter=expiring" class="btn-ghost" style="padding:6px 12px;font-size:12px;color:#0288D1;background:#E3F2FD;border-color:#B3E5FC;">View all →</a>
    </div>
    <table class="data-table">
      <thead><tr>
        <th>Medicine</th><th>Batch No</th><th>Expiry Date</th><th>Stock</th>
      </tr></thead>
      <tbody>
        <?php while($item = mysqli_fetch_assoc($expiring_result)): ?>
        <tr>
          <td style="font-weight:500;"><?php echo htmlspecialchars($item['medicine_name']); ?></td>
          <td style="font-family:'DM Mono',monospace;font-size:12px;color:#6E6E73;"><?php echo htmlspecialchars($item['batch_no']); ?></td>
          <td><span class="badge badge-amber"><?php echo date('d-m-Y',strtotime($item['expiry_date'])); ?></span></td>
          <td style="color:#6E6E73;"><?php echo $item['stock_quantity']; ?> units</td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</main>
</div>

<script>
(function tick(){
  var d=new Date(),h=d.getHours(),m=d.getMinutes(),s=d.getSeconds(),a=h>=12?'PM':'AM';
  h=h%12||12;
  var el=document.getElementById('clk');
  if(el) el.textContent=(h<10?'0'+h:h)+':'+(m<10?'0'+m:m)+':'+(s<10?'0'+s:s)+' '+a;
  setTimeout(tick,1000);
})();
lucide.createIcons();
</script>
</body>
</html>