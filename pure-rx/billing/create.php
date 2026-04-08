<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$bill_no          = 'BILL-' . date('Ymd') . '-' . rand(1000,9999);
$medicines_result = mysqli_query($conn, "SELECT * FROM medicines ORDER BY medicine_name");
$settings         = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings WHERE id=1"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create New Bill — <?php echo htmlspecialchars($settings['shop_name']); ?></title>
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
.field-label{display:block;font-size:12px;font-weight:600;color:#6E6E73;margin-bottom:6px;}
.field{width:100%;padding:10px 14px;border:1.5px solid rgba(0,0,0,0.09);border-radius:10px;font-family:inherit;font-size:13.5px;color:#1D1D1F;background:#fff;outline:none;transition:border-color .18s,box-shadow .18s;}
.field:focus{border-color:#0071E3;box-shadow:0 0 0 3px rgba(0,113,227,0.1);}
.field:read-only{background:#F5F5F7;cursor:not-allowed;}
.btn-primary{background:#0071E3;color:#fff;border:none;border-radius:10px;font-weight:600;font-size:13px;padding:9px 16px;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:background .18s;font-family:inherit;text-decoration:none;}
.btn-primary:hover{background:#005CC8;}
.btn-green{background:#2E7D32;color:#fff;border:none;border-radius:10px;font-weight:600;font-size:13.5px;padding:10px 22px;cursor:pointer;display:inline-flex;align-items:center;gap:7px;transition:background .18s;font-family:inherit;}
.btn-green:hover{background:#1B5E20;}
.btn-ghost{background:#F5F5F7;color:#6E6E73;border:1px solid rgba(0,0,0,0.08);border-radius:10px;font-weight:600;font-size:13.5px;padding:10px 18px;cursor:pointer;display:inline-flex;align-items:center;gap:7px;transition:background .18s;font-family:inherit;text-decoration:none;}
.btn-ghost:hover{background:#ECECF1;color:#1D1D1F;}
.section-icon{width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.data-table{width:100%;border-collapse:collapse;font-size:13.5px;}
.data-table thead th{padding:10px 18px;font-size:11px;font-weight:600;color:#6E6E73;text-transform:uppercase;letter-spacing:.6px;text-align:left;background:#FAFAFA;border-bottom:1px solid rgba(0,0,0,0.06);}
.data-table tbody td{padding:12px 18px;border-bottom:1px solid rgba(0,0,0,0.04);}
.data-table tfoot td{padding:11px 18px;background:#FAFAFA;font-size:13.5px;}
.pay-card{border:1.5px solid rgba(0,0,0,0.08);border-radius:12px;padding:14px 16px;text-align:center;cursor:pointer;transition:all .18s;flex:1;}
.pay-card.selected{border-color:#2E7D32;background:#E8F5E9;}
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
<main style="padding:28px 30px;max-width:960px;">

  <!-- Topbar -->
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;" class="anim d1">
    <div>
      <div style="font-size:13px;color:#6E6E73;margin-bottom:3px;display:flex;align-items:center;gap:5px;">
        <a href="index.php" style="color:#0071E3;">Billing</a>
        <span style="color:#C7C7CC;">›</span><span>New Bill</span>
      </div>
      <h1 style="font-size:26px;font-weight:700;letter-spacing:-.6px;color:#1D1D1F;">Create New Bill</h1>
    </div>
    <div style="background:#fff;border:1px solid rgba(0,0,0,0.08);border-radius:10px;padding:7px 14px;font-size:12.5px;color:#6E6E73;font-family:'DM Mono',monospace;"><?php echo $bill_no; ?></div>
  </div>

  <form id="billingForm" method="POST" action="save_bill.php">
    <input type="hidden" name="bill_no" value="<?php echo $bill_no; ?>">

    <!-- Customer Details -->
    <div class="card anim d2" style="padding:22px;margin-bottom:16px;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;">
        <div class="section-icon" style="background:#E3F2FD;"><i data-lucide="user" style="width:17px;height:17px;color:#0071E3;"></i></div>
        <div style="font-size:15px;font-weight:700;color:#1D1D1F;">Customer Details</div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div>
          <label class="field-label">Customer Name <span style="color:#C62828;">*</span></label>
          <input type="text" name="customer_name" id="customer_name" required class="field" placeholder="Enter customer name">
        </div>
        <div>
          <label class="field-label">Phone Number</label>
          <input type="text" name="customer_phone" id="customer_phone" class="field" placeholder="+91 99999 00000">
        </div>
      </div>
    </div>

    <!-- Add Medicines -->
    <div class="card anim d3" style="padding:22px;margin-bottom:16px;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;">
        <div class="section-icon" style="background:#FFEBEE;"><i data-lucide="pill" style="width:17px;height:17px;color:#C62828;"></i></div>
        <div style="font-size:15px;font-weight:700;color:#1D1D1F;">Add Medicines</div>
      </div>
      <div style="background:#F5F5F7;border-radius:12px;padding:16px;border:1px solid rgba(0,0,0,0.06);">
        <div style="display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:12px;align-items:end;">
          <div>
            <label class="field-label">Select Medicine</label>
            <select id="medicine_select" class="field">
              <option value="">Choose medicine…</option>
              <?php while($med = mysqli_fetch_assoc($medicines_result)): ?>
              <option value="<?php echo $med['id']; ?>"
                      data-name="<?php echo htmlspecialchars($med['medicine_name']); ?>"
                      data-price="<?php echo $med['selling_price']; ?>"
                      data-stock="<?php echo $med['stock_quantity']; ?>">
                <?php echo htmlspecialchars($med['medicine_name']); ?> — ₹<?php echo $med['selling_price']; ?> (Stock: <?php echo $med['stock_quantity']; ?>)
              </option>
              <?php endwhile; ?>
            </select>
          </div>
          <div>
            <label class="field-label">Quantity</label>
            <input type="number" id="quantity" min="1" value="1" class="field">
          </div>
          <div>
            <label class="field-label">Unit Price</label>
            <input type="text" id="item_price" readonly class="field" placeholder="₹0.00">
          </div>
          <div style="padding-bottom:1px;">
            <button type="button" onclick="addItem()" class="btn-primary" style="padding:10px 18px;">
              <i data-lucide="plus" style="width:14px;height:14px;"></i> Add
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Cart -->
    <div class="card anim d3" style="overflow:hidden;margin-bottom:16px;">
      <div style="padding:16px 20px 12px;border-bottom:1px solid rgba(0,0,0,0.06);display:flex;align-items:center;gap:10px;">
        <div class="section-icon" style="background:#E8F5E9;"><i data-lucide="shopping-cart" style="width:17px;height:17px;color:#2E7D32;"></i></div>
        <div style="font-size:15px;font-weight:700;color:#1D1D1F;">Cart Items</div>
      </div>
      <table class="data-table">
        <thead><tr><th>Medicine</th><th>Quantity</th><th>Unit Price</th><th>Total</th><th>Remove</th></tr></thead>
        <tbody id="cart_items">
          <tr id="empty_cart_row">
            <td colspan="5" style="text-align:center;padding:32px;color:#6E6E73;font-size:13px;">
              <i data-lucide="shopping-cart" style="width:22px;height:22px;display:block;margin:0 auto 8px;color:#C7C7CC;"></i>
              No medicines added yet
            </td>
          </tr>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="3" style="text-align:right;font-weight:600;color:#6E6E73;">Subtotal</td>
            <td style="font-weight:700;">₹<span id="subtotal">0.00</span></td><td></td>
          </tr>
          <tr>
            <td colspan="3" style="text-align:right;color:#6E6E73;">Discount (₹)</td>
            <td><input type="number" name="discount" id="discount" value="0" min="0" step="0.01" class="field" style="width:110px;padding:7px 10px;" onchange="calculateTotal()"></td><td></td>
          </tr>
          <tr style="background:#E8F5E9;">
            <td colspan="3" style="text-align:right;font-weight:700;font-size:15px;color:#1D1D1F;">Grand Total</td>
            <td style="font-weight:700;font-size:18px;color:#2E7D32;">₹<span id="grand_total">0.00</span></td><td></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Payment & Submit -->
    <div class="card anim d4" style="padding:22px;margin-bottom:24px;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;">
        <div class="section-icon" style="background:#F3E5F5;"><i data-lucide="credit-card" style="width:17px;height:17px;color:#7B1FA2;"></i></div>
        <div style="font-size:15px;font-weight:700;color:#1D1D1F;">Payment Method</div>
      </div>
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;">
        <?php foreach(['Cash'=>'💵','Card'=>'💳','UPI'=>'📱'] as $method=>$emoji): ?>
        <label style="flex:1;cursor:pointer;">
          <input type="radio" name="payment_method" value="<?php echo $method; ?>" <?php echo $method==='Cash'?'checked':''; ?> style="display:none;" onchange="selectPayment('<?php echo $method; ?>')">
          <div class="pay-card <?php echo $method==='Cash'?'selected':''; ?>" id="pay_<?php echo $method; ?>" onclick="document.querySelector('input[value=\'<?php echo $method; ?>\']').checked=true;selectPayment('<?php echo $method; ?>')">
            <div style="font-size:18px;margin-bottom:4px;"><?php echo $emoji; ?></div>
            <div style="font-size:13px;font-weight:600;color:#1D1D1F;"><?php echo $method; ?></div>
          </div>
        </label>
        <?php endforeach; ?>
      </div>
      <div id="cart_data"></div>
      <div style="display:flex;align-items:center;justify-content:flex-end;gap:12px;">
        <a href="index.php" class="btn-ghost">
          <i data-lucide="arrow-left" style="width:14px;height:14px;"></i> Cancel
        </a>
        <button type="submit" onclick="return validateCart()" class="btn-green">
          <i data-lucide="save" style="width:14px;height:14px;"></i> Save Bill
        </button>
      </div>
    </div>
  </form>
</main>
</div>

<script src="../assets/js/billing.js"></script>
<script>
lucide.createIcons();

function selectPayment(method){
  document.querySelectorAll('.pay-card').forEach(function(el){ el.classList.remove('selected'); });
  var el = document.getElementById('pay_'+method);
  if(el) el.classList.add('selected');
}

document.getElementById('medicine_select').addEventListener('change',function(){
  var opt=this.options[this.selectedIndex];
  document.getElementById('item_price').value=opt.dataset.price?'₹'+parseFloat(opt.dataset.price).toFixed(2):'';
});

var cartItems=[];
function addItem(){
  var sel=document.getElementById('medicine_select');
  var opt=sel.options[sel.selectedIndex];
  if(!opt.value){alert('Please select a medicine.');return;}
  var qty=parseInt(document.getElementById('quantity').value)||1;
  var price=parseFloat(opt.dataset.price)||0;
  var stock=parseInt(opt.dataset.stock)||0;
  if(qty>stock){alert('Quantity exceeds available stock ('+stock+').');return;}
  var existing=cartItems.find(function(i){return i.id==opt.value;});
  if(existing){existing.qty+=qty;}
  else{cartItems.push({id:opt.value,name:opt.dataset.name,price:price,qty:qty});}
  renderCart();
}

function removeItem(id){
  cartItems=cartItems.filter(function(i){return i.id!=id;});
  renderCart();
}

function renderCart(){
  var tbody=document.getElementById('cart_items');
  tbody.innerHTML='';
  if(!cartItems.length){
    tbody.innerHTML='<tr id="empty_cart_row"><td colspan="5" style="text-align:center;padding:32px;color:#6E6E73;font-size:13px;">No medicines added yet</td></tr>';
    calculateTotal();return;
  }
  cartItems.forEach(function(item){
    var total=(item.price*item.qty).toFixed(2);
    var tr=document.createElement('tr');
    tr.innerHTML='<td style="font-weight:500;padding:12px 18px;border-bottom:1px solid rgba(0,0,0,0.04);">'+item.name+'</td>'+
      '<td style="padding:12px 18px;border-bottom:1px solid rgba(0,0,0,0.04);"><span style="background:#E3F2FD;color:#0071E3;font-size:12px;font-weight:600;padding:3px 10px;border-radius:20px;">'+item.qty+'</span></td>'+
      '<td style="padding:12px 18px;border-bottom:1px solid rgba(0,0,0,0.04);color:#6E6E73;">₹'+item.price.toFixed(2)+'</td>'+
      '<td style="padding:12px 18px;border-bottom:1px solid rgba(0,0,0,0.04);font-weight:700;">₹'+total+'</td>'+
      '<td style="padding:12px 18px;border-bottom:1px solid rgba(0,0,0,0.04);">'+
        '<button type="button" onclick="removeItem(\''+item.id+'\')" style="width:28px;height:28px;border-radius:8px;background:#FFEBEE;border:none;cursor:pointer;color:#C62828;display:flex;align-items:center;justify-content:center;">'+
          '<svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="#C62828" stroke-width="2" stroke-linecap="round"><line x1="2" y1="2" x2="10" y2="10"/><line x1="10" y1="2" x2="2" y2="10"/></svg>'+
        '</button></td>';
    tbody.appendChild(tr);
  });
  calculateTotal();
  updateHiddenInputs();
}

function calculateTotal(){
  var sub=cartItems.reduce(function(s,i){return s+(i.price*i.qty);},0);
  var disc=parseFloat(document.getElementById('discount').value)||0;
  var grand=Math.max(0,sub-disc);
  document.getElementById('subtotal').textContent=sub.toFixed(2);
  document.getElementById('grand_total').textContent=grand.toFixed(2);
}

function updateHiddenInputs(){
  var div=document.getElementById('cart_data');
  div.innerHTML='';
  cartItems.forEach(function(item,i){
    div.innerHTML+='<input type="hidden" name="items['+i+'][medicine_id]" value="'+item.id+'">'+
      '<input type="hidden" name="items['+i+'][quantity]" value="'+item.qty+'">'+
      '<input type="hidden" name="items['+i+'][price]" value="'+item.price+'">';
  });
}

function validateCart(){
  if(!cartItems.length){alert('Please add at least one medicine to the bill.');return false;}
  if(!document.getElementById('customer_name').value.trim()){alert('Please enter customer name.');return false;}
  return true;
}
</script>
</body>
</html>