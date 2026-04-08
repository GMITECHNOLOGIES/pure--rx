<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$settings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM settings WHERE id=1"));

if($_SERVER['REQUEST_METHOD']=='POST' && !isset($_POST['change_password'])){
    $shop_name=mysqli_real_escape_string($conn,$_POST['shop_name']);
    $address=mysqli_real_escape_string($conn,$_POST['address']);
    $contact=mysqli_real_escape_string($conn,$_POST['contact']);
    $gst_no=mysqli_real_escape_string($conn,$_POST['gst_no']);
    if(mysqli_query($conn,"UPDATE settings SET shop_name='$shop_name',address='$address',contact='$contact',gst_no='$gst_no' WHERE id=1")){
        $success="Settings updated successfully.";
        $settings=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM settings WHERE id=1"));
    } else {$error="Error: ".mysqli_error($conn);}
}

if(isset($_POST['change_password'])){
    $user=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=1"));
    if(password_verify($_POST['current_password'],$user['password'])){
        if($_POST['new_password']==$_POST['confirm_password']){
            $h=password_hash($_POST['new_password'],PASSWORD_DEFAULT);
            mysqli_query($conn,"UPDATE users SET password='$h' WHERE id=1")?$pass_success="Password changed successfully.":$pass_error="Error changing password.";
        } else {$pass_error="New passwords do not match.";}
    } else {$pass_error="Current password is incorrect.";}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Settings — <?php echo htmlspecialchars($settings['shop_name']); ?></title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',system-ui,sans-serif;background:#F5F5F7;color:#1D1D1F;display:flex;min-height:100vh;}
a{text-decoration:none;color:inherit;}
.glass-sidebar{background:rgba(255,255,255,0.82);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);border-right:1px solid rgba(0,0,0,0.07);}
.nav-item{display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:12px;color:#6E6E73;font-size:13.5px;font-weight:500;transition:all .18s;width:100%;text-align:left;border:none;background:none;text-decoration:none;}
.nav-item:hover{background:rgba(0,0,0,0.05);color:#1D1D1F;}
.nav-item.active{background:#F5F5F7;color:#1D1D1F;font-weight:600;}
.nav-icon{width:30px;height:30px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.section-label{font-size:10px;font-weight:600;color:#6E6E73;letter-spacing:.8px;text-transform:uppercase;padding:0 6px;margin-bottom:4px;}
.card{background:#fff;border:1px solid rgba(0,0,0,0.06);border-radius:18px;box-shadow:0 1px 8px rgba(0,0,0,0.04);}
.field-label{display:block;font-size:12px;font-weight:600;color:#6E6E73;margin-bottom:6px;}
.field{width:100%;padding:10px 14px;border:1.5px solid rgba(0,0,0,0.09);border-radius:10px;font-family:inherit;font-size:13.5px;color:#1D1D1F;background:#fff;outline:none;transition:border-color .18s,box-shadow .18s;}
.field:focus{border-color:#0071E3;box-shadow:0 0 0 3px rgba(0,113,227,0.1);}
textarea.field{resize:vertical;}
.section-icon{width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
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
    <a href="../purchases/index.php" class="nav-item"><span class="nav-icon" style="background:#F3E5F5;"><i data-lucide="shopping-cart" style="width:15px;height:15px;color:#7B1FA2;"></i></span>Purchases</a>
    <a href="../reports/index.php" class="nav-item"><span class="nav-icon" style="background:#E8EAF6;"><i data-lucide="file-text" style="width:15px;height:15px;color:#3949AB;"></i></span>Reports</a>
  </div>
  <div class="section-label">System</div>
  <div style="display:flex;flex-direction:column;gap:2px;margin-bottom:12px;margin-top:4px;">
    <a href="index.php" class="nav-item active"><span class="nav-icon" style="background:#F5F5F7;"><i data-lucide="settings" style="width:15px;height:15px;color:#6E6E73;"></i></span>Settings</a>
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
<main style="padding:28px 30px;max-width:720px;">

  <div style="margin-bottom:26px;" class="anim d1">
    <p style="font-size:13px;color:#6E6E73;margin-bottom:3px;"><?php echo date('l, d M Y'); ?></p>
    <h1 style="font-size:26px;font-weight:700;letter-spacing:-.6px;color:#1D1D1F;">Settings</h1>
  </div>

  <!-- Shop Info -->
  <div class="card anim d2" style="padding:24px;margin-bottom:18px;">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
      <div class="section-icon" style="background:#F5F5F7;"><i data-lucide="building-2" style="width:17px;height:17px;color:#6E6E73;"></i></div>
      <div style="font-size:15px;font-weight:700;color:#1D1D1F;">Shop Information</div>
    </div>

    <?php if(isset($success)): ?>
    <div style="background:#E8F5E9;border:1px solid #C8E6C9;border-radius:10px;padding:11px 16px;margin-bottom:16px;display:flex;align-items:center;gap:8px;font-size:13px;font-weight:500;color:#2E7D32;">
      <i data-lucide="check-circle" style="width:15px;height:15px;flex-shrink:0;"></i><?php echo $success; ?>
    </div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
    <div style="background:#FFEBEE;border:1px solid #FFCDD2;border-radius:10px;padding:11px 16px;margin-bottom:16px;font-size:13px;color:#C62828;"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
      <div style="display:flex;flex-direction:column;gap:16px;">
        <div><label class="field-label">Shop Name <span style="color:#C62828;">*</span></label><input type="text" name="shop_name" value="<?php echo htmlspecialchars($settings['shop_name']); ?>" required class="field"></div>
        <div><label class="field-label">Address</label><textarea name="address" rows="3" class="field"><?php echo htmlspecialchars($settings['address']); ?></textarea></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <div><label class="field-label">Contact Number</label><input type="text" name="contact" value="<?php echo htmlspecialchars($settings['contact']); ?>" class="field" placeholder="+91 99999 00000"></div>
          <div><label class="field-label">GST Number</label><input type="text" name="gst_no" value="<?php echo htmlspecialchars($settings['gst_no']); ?>" class="field" placeholder="22AAAAA0000A1Z5"></div>
        </div>
      </div>
      <div style="display:flex;justify-content:flex-end;margin-top:20px;">
        <button type="submit" style="display:inline-flex;align-items:center;gap:7px;padding:10px 20px;background:#1D1D1F;color:#fff;font-size:13.5px;font-weight:600;border:none;border-radius:10px;cursor:pointer;font-family:inherit;transition:background .18s;" onmouseover="this.style.background='#3A3A3C'" onmouseout="this.style.background='#1D1D1F'">
          <i data-lucide="save" style="width:14px;height:14px;"></i> Save Settings
        </button>
      </div>
    </form>
  </div>

  <!-- Change Password -->
  <div class="card anim d3" style="padding:24px;margin-bottom:30px;">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
      <div class="section-icon" style="background:#FFEBEE;"><i data-lucide="lock" style="width:17px;height:17px;color:#C62828;"></i></div>
      <div style="font-size:15px;font-weight:700;color:#1D1D1F;">Change Password</div>
    </div>

    <?php if(isset($pass_success)): ?>
    <div style="background:#E8F5E9;border:1px solid #C8E6C9;border-radius:10px;padding:11px 16px;margin-bottom:16px;display:flex;align-items:center;gap:8px;font-size:13px;font-weight:500;color:#2E7D32;">
      <i data-lucide="check-circle" style="width:15px;height:15px;flex-shrink:0;"></i><?php echo $pass_success; ?>
    </div>
    <?php endif; ?>
    <?php if(isset($pass_error)): ?>
    <div style="background:#FFEBEE;border:1px solid #FFCDD2;border-radius:10px;padding:11px 16px;margin-bottom:16px;font-size:13px;color:#C62828;"><?php echo $pass_error; ?></div>
    <?php endif; ?>

    <form method="POST">
      <div style="display:flex;flex-direction:column;gap:16px;">
        <div><label class="field-label">Current Password <span style="color:#C62828;">*</span></label><input type="password" name="current_password" required class="field" placeholder="Enter current password"></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <div><label class="field-label">New Password <span style="color:#C62828;">*</span></label><input type="password" name="new_password" required class="field" placeholder="New password"></div>
          <div><label class="field-label">Confirm New Password <span style="color:#C62828;">*</span></label><input type="password" name="confirm_password" required class="field" placeholder="Repeat password"></div>
        </div>
      </div>
      <div style="display:flex;justify-content:flex-end;margin-top:20px;">
        <button type="submit" name="change_password" style="display:inline-flex;align-items:center;gap:7px;padding:10px 20px;background:#C62828;color:#fff;font-size:13.5px;font-weight:600;border:none;border-radius:10px;cursor:pointer;font-family:inherit;transition:background .18s;" onmouseover="this.style.background='#B71C1C'" onmouseout="this.style.background='#C62828'">
          <i data-lucide="lock" style="width:14px;height:14px;"></i> Change Password
        </button>
      </div>
    </form>
  </div>

</main>
</div>
<script>lucide.createIcons();</script>
</body>
</html>