<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $medicine_name  = mysqli_real_escape_string($conn, $_POST['medicine_name']);
    $category       = mysqli_real_escape_string($conn, $_POST['category']);
    $generic_name   = mysqli_real_escape_string($conn, $_POST['generic_name']);
    $brand          = mysqli_real_escape_string($conn, $_POST['brand']);
    $purchase_price = $_POST['purchase_price'];
    $selling_price  = $_POST['selling_price'];
    $stock_quantity = $_POST['stock_quantity'];
    $min_stock_level= $_POST['min_stock_level'];
    $batch_no       = mysqli_real_escape_string($conn, $_POST['batch_no']);
    $expiry_date    = $_POST['expiry_date'];
    $company_name   = mysqli_real_escape_string($conn, $_POST['company_name']);
    $rack_no        = mysqli_real_escape_string($conn, $_POST['rack_no']);

    $query = "INSERT INTO medicines (medicine_name,category,generic_name,brand,purchase_price,selling_price,stock_quantity,min_stock_level,batch_no,expiry_date,company_name,rack_no)
              VALUES ('$medicine_name','$category','$generic_name','$brand','$purchase_price','$selling_price','$stock_quantity','$min_stock_level','$batch_no','$expiry_date','$company_name','$rack_no')";
    if(mysqli_query($conn,$query)) { header("Location: index.php?msg=added"); exit(); }
    else { $error = "Error: " . mysqli_error($conn); }
}
$settings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM settings WHERE id=1"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Medicine — <?php echo htmlspecialchars($settings['shop_name']); ?></title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',system-ui,sans-serif;background:#F5F5F7;color:#1D1D1F;display:flex;min-height:100vh;}
a{text-decoration:none;color:inherit;}
.glass-sidebar{background:rgba(255,255,255,0.82);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);border-right:1px solid rgba(0,0,0,0.07);}
.nav-item{display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:12px;color:#6E6E73;font-size:13.5px;font-weight:500;transition:all .18s;width:100%;text-align:left;border:none;background:none;text-decoration:none;}
.nav-item:hover{background:rgba(0,0,0,0.05);color:#1D1D1F;}
.nav-item.active{background:#FFEBEE;color:#C62828;font-weight:600;}
.nav-icon{width:30px;height:30px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.section-label{font-size:10px;font-weight:600;color:#6E6E73;letter-spacing:.8px;text-transform:uppercase;padding:0 6px;margin-bottom:4px;}
.card{background:#fff;border:1px solid rgba(0,0,0,0.06);border-radius:18px;box-shadow:0 1px 8px rgba(0,0,0,0.04);}
.field-label{display:block;font-size:12px;font-weight:600;color:#6E6E73;margin-bottom:6px;letter-spacing:.1px;}
.field{width:100%;padding:10px 14px;border:1.5px solid rgba(0,0,0,0.09);border-radius:10px;font-family:inherit;font-size:13.5px;color:#1D1D1F;background:#fff;outline:none;transition:border-color .18s,box-shadow .18s;}
.field:focus{border-color:#0071E3;box-shadow:0 0 0 3px rgba(0,113,227,0.1);}
.btn-primary{background:#0071E3;color:#fff;border:none;border-radius:10px;font-weight:600;font-size:13.5px;padding:10px 20px;cursor:pointer;display:inline-flex;align-items:center;gap:7px;transition:background .18s;font-family:inherit;}
.btn-primary:hover{background:#005CC8;}
.btn-ghost{background:#F5F5F7;color:#6E6E73;border:1px solid rgba(0,0,0,0.08);border-radius:10px;font-weight:600;font-size:13.5px;padding:10px 18px;cursor:pointer;display:inline-flex;align-items:center;gap:7px;transition:background .18s;font-family:inherit;text-decoration:none;}
.btn-ghost:hover{background:#ECECF1;color:#1D1D1F;}
.section-icon{width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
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
    <a href="index.php" class="nav-item active"><span class="nav-icon" style="background:#FFEBEE;"><i data-lucide="pill" style="width:15px;height:15px;color:#C62828;"></i></span>Medicines</a>
    <a href="../billing/index.php" class="nav-item"><span class="nav-icon" style="background:#E8F5E9;"><i data-lucide="receipt" style="width:15px;height:15px;color:#2E7D32;"></i></span>Billing</a>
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
      <div style="width:32px;height:32px;background:#0071E3;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700;flex-shrink:0;"><?php echo strtoupper(substr($_SESSION['username'],0,2)); ?></div>
      <div style="flex:1;min-width:0;"><div style="font-size:12.5px;font-weight:600;color:#1D1D1F;"><?php echo htmlspecialchars($_SESSION['username']); ?></div><div style="font-size:10.5px;color:#6E6E73;">Administrator</div></div>
      <a href="../logout.php" style="font-size:11px;color:#C62828;font-weight:600;background:#FFEBEE;padding:3px 8px;border-radius:7px;">Logout</a>
    </div>
  </div>
</nav>

<!-- ═══ MAIN ═══ -->
<div style="margin-left:232px;flex:1;overflow-y:auto;min-height:100vh;">
<main style="padding:28px 30px;max-width:900px;">

  <!-- Topbar -->
  <div style="margin-bottom:26px;" class="anim d1">
    <div style="font-size:13px;color:#6E6E73;margin-bottom:4px;display:flex;align-items:center;gap:5px;">
      <a href="index.php" style="color:#0071E3;">Medicines</a>
      <span style="color:#C7C7CC;">›</span>
      <span>Add New</span>
    </div>
    <h1 style="font-size:26px;font-weight:700;letter-spacing:-.6px;color:#1D1D1F;">Add New Medicine</h1>
  </div>

  <?php if(isset($error)): ?>
  <div style="background:#FFEBEE;border:1px solid #FFCDD2;border-radius:12px;padding:12px 18px;margin-bottom:18px;font-size:13px;color:#C62828;" class="anim d1"><?php echo $error; ?></div>
  <?php endif; ?>

  <form method="POST" onsubmit="return validateForm()">

    <!-- Basic Info -->
    <div class="card anim d2" style="padding:22px;margin-bottom:16px;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
        <div class="section-icon" style="background:#FFEBEE;"><i data-lucide="pill" style="width:17px;height:17px;color:#C62828;"></i></div>
        <div style="font-size:15px;font-weight:700;color:#1D1D1F;">Basic Information</div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div>
          <label class="field-label">Medicine Name <span style="color:#C62828;">*</span></label>
          <input type="text" name="medicine_name" required class="field" placeholder="e.g. Paracetamol 500mg">
        </div>
        <div>
          <label class="field-label">Category <span style="color:#C62828;">*</span></label>
          <select name="category" required class="field">
            <option value="">Select Category</option>
            <?php foreach(['Tablet','Capsule','Syrup','Injection','Cream','Drops','Inhaler','Other'] as $cat): ?>
            <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="field-label">Generic Name</label>
          <input type="text" name="generic_name" class="field" placeholder="e.g. Acetaminophen">
        </div>
        <div>
          <label class="field-label">Brand</label>
          <input type="text" name="brand" class="field" placeholder="e.g. Calpol">
        </div>
        <div>
          <label class="field-label">Company Name</label>
          <input type="text" name="company_name" class="field" placeholder="Manufacturer name">
        </div>
        <div>
          <label class="field-label">Rack No</label>
          <input type="text" name="rack_no" class="field" placeholder="e.g. A-12">
        </div>
      </div>
    </div>

    <!-- Pricing & Stock -->
    <div class="card anim d3" style="padding:22px;margin-bottom:16px;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
        <div class="section-icon" style="background:#E8F5E9;"><i data-lucide="indian-rupee" style="width:17px;height:17px;color:#2E7D32;"></i></div>
        <div style="font-size:15px;font-weight:700;color:#1D1D1F;">Pricing & Stock</div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div>
          <label class="field-label">Purchase Price (₹) <span style="color:#C62828;">*</span></label>
          <input type="number" step="0.01" name="purchase_price" required class="field" placeholder="0.00">
        </div>
        <div>
          <label class="field-label">Selling Price (₹) <span style="color:#C62828;">*</span></label>
          <input type="number" step="0.01" name="selling_price" required class="field" placeholder="0.00">
        </div>
        <div>
          <label class="field-label">Stock Quantity <span style="color:#C62828;">*</span></label>
          <input type="number" name="stock_quantity" required class="field" placeholder="0">
        </div>
        <div>
          <label class="field-label">Min Stock Level</label>
          <input type="number" name="min_stock_level" value="10" class="field" placeholder="10">
        </div>
      </div>
    </div>

    <!-- Batch & Expiry -->
    <div class="card anim d4" style="padding:22px;margin-bottom:22px;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
        <div class="section-icon" style="background:#FFF3E0;"><i data-lucide="clock" style="width:17px;height:17px;color:#E65100;"></i></div>
        <div style="font-size:15px;font-weight:700;color:#1D1D1F;">Batch & Expiry</div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div>
          <label class="field-label">Batch No <span style="color:#C62828;">*</span></label>
          <input type="text" name="batch_no" required class="field" placeholder="e.g. BTH2024001" style="font-family:'DM Mono',monospace;">
        </div>
        <div>
          <label class="field-label">Expiry Date <span style="color:#C62828;">*</span></label>
          <input type="date" name="expiry_date" required class="field">
        </div>
      </div>
    </div>

    <!-- Actions -->
    <div style="display:flex;align-items:center;justify-content:flex-end;gap:12px;" class="anim d4">
      <a href="index.php" class="btn-ghost">
        <i data-lucide="arrow-left" style="width:14px;height:14px;"></i> Cancel
      </a>
      <button type="submit" class="btn-primary">
        <i data-lucide="save" style="width:14px;height:14px;"></i> Save Medicine
      </button>
    </div>
  </form>
</main>
</div>

<script>
lucide.createIcons();
function validateForm(){
  var p=parseFloat(document.getElementsByName('purchase_price')[0].value);
  var s=parseFloat(document.getElementsByName('selling_price')[0].value);
  var exp=new Date(document.getElementsByName('expiry_date')[0].value);
  if(s<p){alert('Selling price should be greater than purchase price!');return false;}
  if(exp<new Date()){alert('Expiry date cannot be in the past!');return false;}
  return true;
}
</script>
</body>
</html>