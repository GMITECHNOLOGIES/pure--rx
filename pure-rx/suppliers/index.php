<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
$result   = mysqli_query($conn,"SELECT s.*, (SELECT COUNT(*) FROM purchases WHERE supplier_id=s.id) as purchase_count, (SELECT COUNT(DISTINCT medicine_id) FROM purchases WHERE supplier_id=s.id) as medicine_count FROM suppliers s ORDER BY s.id DESC");
$settings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM settings WHERE id=1"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Suppliers — <?php echo htmlspecialchars($settings['shop_name']); ?></title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',-apple-system,sans-serif;background:#f2f2f7;display:flex;min-height:100vh;}
a{text-decoration:none;}
input:focus{outline:none;}
.nav-a{display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:12px;color:#636366;font-size:13.5px;font-weight:500;text-decoration:none;margin-bottom:2px;transition:all .18s;}
.nav-a:hover{background:rgba(0,0,0,0.05);color:#1c1c1e;}
.nav-a.active{background:#e0f4ff;color:#0a84ff;font-weight:600;}
.icon3d{width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.tbl thead tr th{padding:10px 20px;font-size:10px;font-weight:600;color:#aeaeb2;text-transform:uppercase;letter-spacing:.7px;text-align:left;border-bottom:1px solid rgba(0,0,0,0.06);background:#f9f9fb;}
.tbl tbody tr{transition:background .14s;}
.tbl tbody tr:hover{background:#f9f9fb;}
.tbl tbody tr td{padding:12px 20px;font-size:13px;color:#1c1c1e;border-bottom:1px solid rgba(0,0,0,0.05);}
.tbl tbody tr:last-child td{border-bottom:none;}
::-webkit-scrollbar{width:4px;} ::-webkit-scrollbar-thumb{background:rgba(0,0,0,0.12);border-radius:10px;}
</style>
</head>
<body>

<!-- ═══ SIDEBAR ═══ -->
<aside style="width:245px;height:100vh;position:fixed;top:0;left:0;background:rgba(255,255,255,0.78);backdrop-filter:blur(30px) saturate(180%);-webkit-backdrop-filter:blur(30px) saturate(180%);border-right:1px solid rgba(0,0,0,0.07);display:flex;flex-direction:column;padding:22px 14px;z-index:100;overflow-y:auto;">
  <div style="display:flex;align-items:center;gap:11px;padding:5px 8px;margin-bottom:26px;">
    <div style="width:40px;height:40px;border-radius:12px;background:linear-gradient(145deg,#4cd964,#30d158);box-shadow:0 6px 16px rgba(48,209,88,0.4),inset 0 1px 0 rgba(255,255,255,0.35);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="22" height="22" viewBox="0 0 22 22" fill="none"><path d="M6 3C6 3 9 6 11 11C13 16 16 19 16 19" stroke="white" stroke-width="2.2" stroke-linecap="round"/><path d="M16 3C16 3 13 6 11 11C9 16 6 19 6 19" stroke="rgba(255,255,255,0.5)" stroke-width="2.2" stroke-linecap="round"/><line x1="7.5" y1="7" x2="14.5" y2="7" stroke="white" stroke-width="1.6" stroke-linecap="round"/><line x1="6.5" y1="11" x2="15.5" y2="11" stroke="white" stroke-width="1.6" stroke-linecap="round"/><line x1="7.5" y1="15" x2="14.5" y2="15" stroke="white" stroke-width="1.6" stroke-linecap="round"/></svg></div>
    <div><div style="font-size:14px;font-weight:700;letter-spacing:-.4px;color:#1c1c1e;"><?php echo htmlspecialchars($settings['shop_name']); ?></div><div style="font-size:11px;color:#aeaeb2;">Admin Dashboard</div></div>
  </div>
  <div style="font-size:9.5px;font-weight:600;color:#aeaeb2;letter-spacing:.9px;text-transform:uppercase;padding:0 8px;margin-bottom:5px;">Overview</div>
  <a href="../pages/index.php" class="nav-a"><div class="icon3d" style="background:linear-gradient(145deg,#409cff,#007aff);box-shadow:0 4px 12px rgba(0,122,255,0.42),inset 0 1px 0 rgba(255,255,255,0.3);"><svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="white" stroke-width="1.7" stroke-linecap="round"><rect x="1" y="1" width="6" height="6" rx="1.5"/><rect x="9" y="1" width="6" height="6" rx="1.5"/><rect x="1" y="9" width="6" height="6" rx="1.5"/><rect x="9" y="9" width="6" height="6" rx="1.5"/></svg></div>Dashboard</a>
  <a href="../pages/analytics.php" class="nav-a"><div class="icon3d" style="background:linear-gradient(145deg,#4cd964,#30d158);box-shadow:0 4px 12px rgba(48,209,88,0.38),inset 0 1px 0 rgba(255,255,255,0.3);"><svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="white" stroke-width="1.7" stroke-linecap="round"><polyline points="1,12 5,8 8,10 11,5 15,3"/><line x1="1" y1="15" x2="15" y2="15"/></svg></div>Analytics</a>
  <div style="font-size:9.5px;font-weight:600;color:#aeaeb2;letter-spacing:.9px;text-transform:uppercase;padding:0 8px;margin:14px 0 5px;">Management</div>
  <a href="../medicines/index.php" class="nav-a"><div class="icon3d" style="background:linear-gradient(145deg,#ff6961,#ff3b30);box-shadow:0 4px 12px rgba(255,59,48,0.38),inset 0 1px 0 rgba(255,255,255,0.3);"><svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="white" stroke-width="1.7" stroke-linecap="round"><path d="M6 1v6L2 13a1 1 0 0 0 .9 1.5h10.2A1 1 0 0 0 14 13L10 7V1"/><line x1="4" y1="1" x2="12" y2="1"/></svg></div>Medicines</a>
  <a href="../billing/index.php" class="nav-a"><div class="icon3d" style="background:linear-gradient(145deg,#4cd964,#30d158);box-shadow:0 4px 12px rgba(48,209,88,0.38),inset 0 1px 0 rgba(255,255,255,0.3);"><svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="white" stroke-width="1.7" stroke-linecap="round"><rect x="1" y="3" width="14" height="10" rx="2"/><line x1="1" y1="7" x2="15" y2="7"/><line x1="5" y1="11" x2="7" y2="11"/></svg></div>Billing</a>
  <a href="../inventory/index.php" class="nav-a"><div class="icon3d" style="background:linear-gradient(145deg,#ffd426,#ff9f0a);box-shadow:0 4px 12px rgba(255,159,10,0.38),inset 0 1px 0 rgba(255,255,255,0.3);"><svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="white" stroke-width="1.7" stroke-linecap="round"><rect x="1" y="7" width="14" height="8" rx="1.5"/><path d="M3 7V5a5 5 0 0 1 10 0v2"/></svg></div>Inventory</a>
  <a href="index.php" class="nav-a active"><div class="icon3d" style="background:linear-gradient(145deg,#64d2ff,#0a84ff);box-shadow:0 4px 12px rgba(10,132,255,0.42),inset 0 1px 0 rgba(255,255,255,0.3);"><svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="white" stroke-width="1.7" stroke-linecap="round"><circle cx="8" cy="5" r="3"/><path d="M2 14c0-3.3 2.7-6 6-6s6 2.7 6 6"/></svg></div>Suppliers</a>
  <a href="../purchases/index.php" class="nav-a"><div class="icon3d" style="background:linear-gradient(145deg,#bf5af2,#9b27d4);box-shadow:0 4px 12px rgba(155,39,212,0.38),inset 0 1px 0 rgba(255,255,255,0.3);"><svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="white" stroke-width="1.7" stroke-linecap="round"><circle cx="6" cy="13" r="1.5"/><circle cx="12" cy="13" r="1.5"/><polyline points="1,1 3,1 5,10 13,10 15,4 4,4"/></svg></div>Purchases</a>
  <a href="../reports/index.php" class="nav-a"><div class="icon3d" style="background:linear-gradient(145deg,#5e5ce6,#3634a3);box-shadow:0 4px 12px rgba(94,92,230,0.38),inset 0 1px 0 rgba(255,255,255,0.3);"><svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="white" stroke-width="1.7" stroke-linecap="round"><rect x="2" y="1" width="12" height="14" rx="2"/><line x1="5" y1="5" x2="11" y2="5"/><line x1="5" y1="8" x2="11" y2="8"/><line x1="5" y1="11" x2="8" y2="11"/></svg></div>Reports</a>
  <div style="font-size:9.5px;font-weight:600;color:#aeaeb2;letter-spacing:.9px;text-transform:uppercase;padding:0 8px;margin:14px 0 5px;">System</div>
  <a href="../settings/index.php" class="nav-a"><div class="icon3d" style="background:linear-gradient(145deg,#8e8e93,#636366);box-shadow:0 4px 10px rgba(0,0,0,0.25),inset 0 1px 0 rgba(255,255,255,0.2);"><svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="white" stroke-width="1.7" stroke-linecap="round"><circle cx="8" cy="8" r="2.5"/><path d="M8 1v1.5M8 13.5V15M1 8h1.5M13.5 8H15M3.05 3.05l1.06 1.06M11.9 11.9l1.05 1.05M3.05 12.95l1.06-1.06M11.9 4.1l1.05-1.05"/></svg></div>Settings</a>
  <a href="../backup/export.php" class="nav-a"><div class="icon3d" style="background:linear-gradient(145deg,#32ade6,#0071a4);box-shadow:0 4px 12px rgba(0,113,164,0.38),inset 0 1px 0 rgba(255,255,255,0.3);"><svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="white" stroke-width="1.7" stroke-linecap="round"><polyline points="8,1 8,9 5,6"/><polyline points="8,9 11,6"/><path d="M13 10a4 4 0 0 1-4 5H6a4 4 0 0 1-3-4.9"/><path d="M2 9A5 5 0 0 1 12 6"/></svg></div>Backup</a>
  <div style="margin-top:auto;padding-top:14px;border-top:1px solid rgba(0,0,0,0.07);">
    <div style="display:flex;align-items:center;gap:10px;padding:8px 8px;border-radius:12px;" onmouseover="this.style.background='rgba(0,0,0,0.04)'" onmouseout="this.style.background='transparent'">
      <div style="width:34px;height:34px;background:linear-gradient(135deg,#409cff,#007aff);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:13px;font-weight:700;flex-shrink:0;"><?php echo strtoupper(substr($_SESSION['username'],0,2)); ?></div>
      <div style="flex:1;min-width:0;"><div style="font-size:13px;font-weight:600;color:#1c1c1e;"><?php echo htmlspecialchars($_SESSION['username']); ?></div><div style="font-size:11px;color:#aeaeb2;">Administrator</div></div>
      <a href="../logout.php" style="font-size:11px;color:#ff3b30;font-weight:600;background:#ffebea;padding:4px 9px;border-radius:8px;text-decoration:none;">Logout</a>
    </div>
  </div>
</aside>

<!-- ═══ MAIN ═══ -->
<main style="margin-left:245px;flex:1;padding:30px 34px;min-height:100vh;">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;">
    <div><div style="font-size:13px;color:#aeaeb2;margin-bottom:3px;"><?php echo date('l, d M Y'); ?></div><h1 style="font-size:26px;font-weight:700;letter-spacing:-.8px;color:#1c1c1e;margin:0;">Supplier Management</h1></div>
    <a href="add.php" style="display:inline-flex;align-items:center;gap:8px;padding:9px 18px;background:linear-gradient(145deg,#64d2ff,#0a84ff);color:white;font-size:13.5px;font-weight:600;border-radius:12px;box-shadow:0 4px 12px rgba(10,132,255,0.38),inset 0 1px 0 rgba(255,255,255,0.25);text-decoration:none;transition:all .2s;" onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">
      <svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>
      Add New Supplier
    </a>
  </div>

  <?php if(isset($_GET['msg'])): ?>
  <div style="background:#e8f9ed;border:1px solid rgba(48,209,88,0.2);border-radius:14px;padding:13px 18px;margin-bottom:18px;display:flex;align-items:center;gap:8px;font-size:13px;color:#25a244;font-weight:500;">
    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="#25a244" stroke-width="2" stroke-linecap="round"><path d="M13 3L6 12l-3-3"/></svg>
    Supplier <?php echo htmlspecialchars($_GET['msg']); ?> successfully.
  </div>
  <?php endif; ?>

  <div style="background:white;border-radius:22px;box-shadow:0 4px 16px rgba(0,0,0,0.07);border:1px solid rgba(0,0,0,0.05);overflow:hidden;">
    <div style="padding:18px 22px 14px;border-bottom:1px solid rgba(0,0,0,0.06);">
      <div style="font-size:15px;font-weight:650;letter-spacing:-.3px;color:#1c1c1e;">All Suppliers</div>
      <div style="font-size:11.5px;color:#aeaeb2;margin-top:2px;"><?php echo mysqli_num_rows($result); ?> supplier(s) registered</div>
    </div>
    <div style="overflow-x:auto;">
      <table class="tbl" style="width:100%;border-collapse:collapse;">
        <thead><tr><th>#</th><th>Supplier Name</th><th>Phone</th><th>Address</th><th>Purchases</th><th>Medicines</th><th>Added On</th><th>Actions</th></tr></thead>
        <tbody>
          <?php if(mysqli_num_rows($result)>0): while($row=mysqli_fetch_assoc($result)): ?>
          <tr>
            <td style="font-family:'DM Mono',monospace;font-size:11.5px;color:#aeaeb2;">#<?php echo $row['id']; ?></td>
            <td>
              <div style="display:flex;align-items:center;gap:9px;">
                <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#64d2ff,#0a84ff);display:flex;align-items:center;justify-content:center;color:white;font-size:12px;font-weight:700;flex-shrink:0;"><?php echo strtoupper(substr($row['supplier_name'],0,1)); ?></div>
                <span style="font-weight:600;"><?php echo htmlspecialchars($row['supplier_name']); ?></span>
              </div>
            </td>
            <td style="font-family:'DM Mono',monospace;font-size:12px;color:#636366;"><?php echo htmlspecialchars($row['phone']); ?></td>
            <td style="color:#636366;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo htmlspecialchars($row['address']); ?></td>
            <td><span style="background:#e5f0ff;color:#007aff;font-size:12px;font-weight:600;padding:3px 9px;border-radius:20px;"><?php echo $row['purchase_count']; ?></span></td>
            <td><span style="background:#e8f9ed;color:#25a244;font-size:12px;font-weight:600;padding:3px 9px;border-radius:20px;"><?php echo $row['medicine_count']; ?></span></td>
            <td style="font-family:'DM Mono',monospace;font-size:12px;color:#aeaeb2;"><?php echo date('d-m-Y',strtotime($row['created_at'])); ?></td>
            <td>
              <div style="display:flex;align-items:center;gap:6px;">
                <a href="edit.php?id=<?php echo $row['id']; ?>" style="display:inline-flex;align-items:center;gap:5px;padding:5px 11px;border-radius:9px;background:#e5f0ff;color:#007aff;font-size:12px;font-weight:600;text-decoration:none;">
                  <svg width="11" height="11" viewBox="0 0 14 14" fill="none" stroke="#007aff" stroke-width="2" stroke-linecap="round"><path d="M9 2l3 3L4 13H1v-3L9 2z"/></svg>Edit
                </a>
                <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure? This will also delete all purchase records for this supplier.')" style="display:inline-flex;align-items:center;gap:5px;padding:5px 11px;border-radius:9px;background:#ffebea;color:#ff3b30;font-size:12px;font-weight:600;text-decoration:none;">
                  <svg width="11" height="11" viewBox="0 0 14 14" fill="none" stroke="#ff3b30" stroke-width="2" stroke-linecap="round"><polyline points="2,3 12,3"/><path d="M5 3V1h4v2"/><rect x="3" y="3" width="8" height="10" rx="1.5"/></svg>Delete
                </a>
              </div>
            </td>
          </tr>
          <?php endwhile;else: ?>
          <tr><td colspan="8" style="text-align:center;padding:48px;color:#aeaeb2;font-size:13px;">No suppliers found. Add your first supplier!</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</body>
</html>