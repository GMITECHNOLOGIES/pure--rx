<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$dailyRevenue = [];
$dailyResult  = mysqli_query($conn, "SELECT DATE(bill_date) as bill_date, COALESCE(SUM(net_amount),0) as revenue FROM bills WHERE bill_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) GROUP BY DATE(bill_date) ORDER BY bill_date ASC");
while($row = mysqli_fetch_assoc($dailyResult)) $dailyRevenue[] = $row;

$topMedicines   = [];
$medicinesResult= mysqli_query($conn, "SELECT m.medicine_name, SUM(bi.quantity) as total_qty, SUM(bi.total) as revenue FROM bill_items bi JOIN medicines m ON bi.medicine_id=m.id JOIN bills b ON bi.bill_id=b.id WHERE MONTH(b.bill_date)=MONTH(CURDATE()) AND YEAR(b.bill_date)=YEAR(CURDATE()) GROUP BY bi.medicine_id ORDER BY revenue DESC LIMIT 5");
while($row = mysqli_fetch_assoc($medicinesResult)) $topMedicines[] = $row;

$categoryResult = mysqli_query($conn, "SELECT m.category, COUNT(*) as count, SUM(bi.total) as revenue FROM bill_items bi JOIN medicines m ON bi.medicine_id=m.id JOIN bills b ON bi.bill_id=b.id WHERE MONTH(b.bill_date)=MONTH(CURDATE()) AND YEAR(b.bill_date)=YEAR(CURDATE()) GROUP BY m.category ORDER BY revenue DESC");

$monthlyResult  = mysqli_query($conn, "SELECT DATE_FORMAT(bill_date,'%Y-%m') as month, SUM(net_amount) as revenue, COUNT(*) as bill_count FROM bills WHERE bill_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY DATE_FORMAT(bill_date,'%Y-%m') ORDER BY month DESC");

$paymentData = [];
$paymentResult = mysqli_query($conn, "SELECT payment_method, COUNT(*) as count, SUM(net_amount) as total FROM bills WHERE MONTH(bill_date)=MONTH(CURDATE()) AND YEAR(bill_date)=YEAR(CURDATE()) GROUP BY payment_method");
while($row = mysqli_fetch_assoc($paymentResult)) $paymentData[] = $row;

$statsRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(net_amount),0) as total_revenue, COUNT(*) as total_bills, COALESCE(AVG(net_amount),0) as avg_bill, COUNT(DISTINCT customer_name) as unique_customers FROM bills WHERE MONTH(bill_date)=MONTH(CURDATE()) AND YEAR(bill_date)=YEAR(CURDATE())"));
$monthRevenue = $statsRow['total_revenue'];
$monthBills   = $statsRow['total_bills'];
$monthAvgBill = $statsRow['avg_bill'];
$monthPatients= $statsRow['unique_customers'];

$settings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM settings WHERE id=1"));
function formatCurrency($a){ return '₹'.number_format($a,2); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Analytics — <?php echo htmlspecialchars($settings['shop_name']); ?></title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
.card-hover{transition:box-shadow .2s,transform .2s;}
.card-hover:hover{box-shadow:0 6px 24px rgba(0,0,0,0.09);transform:translateY(-2px);}
.badge-green{background:#E8F5E9;color:#2E7D32;}
.data-table{width:100%;border-collapse:collapse;font-size:13.5px;}
.data-table thead th{padding:10px 20px;font-size:11px;font-weight:600;color:#6E6E73;text-transform:uppercase;letter-spacing:.6px;text-align:left;background:#FAFAFA;border-bottom:1px solid rgba(0,0,0,0.06);}
.data-table tbody tr{border-bottom:1px solid rgba(0,0,0,0.04);transition:background .12s;}
.data-table tbody tr:hover{background:#F9FAFB;}
.data-table tbody td{padding:11px 20px;}
.data-table tbody tr:last-child{border-bottom:none;}
@keyframes fadeUp{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
.anim{animation:fadeUp .35s ease both;}
.d1{animation-delay:.05s}.d2{animation-delay:.10s}.d3{animation-delay:.15s}.d4{animation-delay:.20s}.d5{animation-delay:.25s}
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
    <a href="analytics.php" class="nav-item active"><span class="nav-icon" style="background:#F3E5F5;"><i data-lucide="bar-chart-3" style="width:15px;height:15px;color:#7B1FA2;"></i></span>Analytics</a>
  </div>
  <div class="section-label">Management</div>
  <div style="display:flex;flex-direction:column;gap:2px;margin-bottom:12px;margin-top:4px;">
    <a href="../medicines/index.php" class="nav-item"><span class="nav-icon" style="background:#FFEBEE;"><i data-lucide="pill" style="width:15px;height:15px;color:#C62828;"></i></span>Medicines</a>
    <a href="../billing/index.php" class="nav-item"><span class="nav-icon" style="background:#E8F5E9;"><i data-lucide="receipt" style="width:15px;height:15px;color:#2E7D32;"></i></span>Billing</a>
    <a href="../inventory/index.php" class="nav-item"><span class="nav-icon" style="background:#FFF3E0;"><i data-lucide="package" style="width:15px;height:15px;color:#E65100;"></i></span>Inventory</a>
    <a href="../suppliers/index.php" class="nav-item"><span class="nav-icon" style="background:#E3F2FD;"><i data-lucide="truck" style="width:15px;height:15px;color:#0288D1;"></i></span>Suppliers</a>
    <a href="../purchases/index.php" class="nav-item"><span class="nav-icon" style="background:#F3E5F5;"><i data-lucide="shopping-cart" style="width:15px;height:15px;color:#7B1FA2;"></i></span>Purchases</a>
    <a href="index.php" class="nav-item"><span class="nav-icon" style="background:#E8EAF6;"><i data-lucide="file-text" style="width:15px;height:15px;color:#3949AB;"></i></span>Reports</a>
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

  <!-- Sticky header -->
  <header style="background:rgba(255,255,255,0.9);backdrop-filter:blur(16px);border-bottom:1px solid rgba(0,0,0,0.07);padding:0 30px;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;">
    <div>
      <h1 style="font-size:19px;font-weight:700;letter-spacing:-.4px;color:#1D1D1F;">Analytics</h1>
      <p style="font-size:11.5px;color:#6E6E73;margin-top:1px;">Business performance — <?php echo date('F Y'); ?></p>
    </div>
    <div style="display:flex;align-items:center;gap:12px;">
      <div style="font-size:12px;color:#6E6E73;font-family:'DM Mono',monospace;background:#F5F5F7;padding:6px 12px;border-radius:8px;" id="ttime"></div>
    </div>
  </header>

  <main style="padding:24px 30px;max-width:1280px;">

    <!-- KPI Cards -->
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;">
      <?php
      $kpis = [
        ['label'=>'Monthly Revenue','val'=>formatCurrency($monthRevenue),'bg'=>'#E8F5E9','icon_bg'=>'#2E7D32','icon'=>'indian-rupee','sub'=>'This month'],
        ['label'=>'Total Bills','val'=>$monthBills,'bg'=>'#E3F2FD','icon_bg'=>'#0071E3','icon'=>'receipt','sub'=>'This month'],
        ['label'=>'Avg. Bill Value','val'=>formatCurrency($monthAvgBill),'bg'=>'#FFF3E0','icon_bg'=>'#E65100','icon'=>'trending-up','sub'=>'This month'],
        ['label'=>'Unique Patients','val'=>$monthPatients,'bg'=>'#F3E5F5','icon_bg'=>'#7B1FA2','icon'=>'users','sub'=>'This month'],
      ];
      foreach($kpis as $i=>$k): ?>
      <div class="card card-hover anim" style="padding:20px;animation-delay:<?php echo ($i+1)*.05; ?>s;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
          <div style="width:38px;height:38px;border-radius:10px;background:<?php echo $k['bg']; ?>;display:flex;align-items:center;justify-content:center;">
            <i data-lucide="<?php echo $k['icon']; ?>" style="width:18px;height:18px;color:<?php echo $k['icon_bg']; ?>;"></i>
          </div>
          <span style="font-size:10.5px;font-weight:600;padding:3px 8px;border-radius:999px;background:#F5F5F7;color:#6E6E73;"><?php echo $k['sub']; ?></span>
        </div>
        <div style="font-size:11px;font-weight:600;color:#6E6E73;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px;"><?php echo $k['label']; ?></div>
        <div style="font-size:28px;font-weight:700;letter-spacing:-1px;color:#1D1D1F;line-height:1;"><?php echo $k['val']; ?></div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Charts row -->
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;margin-bottom:18px;">
      <div class="card anim d3" style="padding:22px;">
        <div style="font-size:14.5px;font-weight:700;color:#1D1D1F;margin-bottom:2px;">Daily Revenue</div>
        <div style="font-size:12px;color:#6E6E73;margin-bottom:18px;">Last 7 days performance</div>
        <div style="position:relative;height:210px;"><canvas id="revenueChart"></canvas></div>
      </div>
      <div class="card anim d4" style="padding:22px;">
        <div style="font-size:14.5px;font-weight:700;color:#1D1D1F;margin-bottom:2px;">Payment Methods</div>
        <div style="font-size:12px;color:#6E6E73;margin-bottom:18px;">Revenue by type</div>
        <div style="position:relative;height:210px;"><canvas id="paymentChart"></canvas></div>
      </div>
    </div>

    <!-- Tables row -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:18px;">

      <!-- Top Medicines -->
      <div class="card anim d3" style="overflow:hidden;">
        <div style="padding:16px 20px 12px;border-bottom:1px solid rgba(0,0,0,0.06);">
          <div style="font-size:14.5px;font-weight:700;color:#1D1D1F;">Top Selling Medicines</div>
          <div style="font-size:11.5px;color:#6E6E73;margin-top:1px;">Best performers this month</div>
        </div>
        <table class="data-table">
          <thead><tr><th>#</th><th>Medicine</th><th>Qty</th><th>Revenue</th></tr></thead>
          <tbody>
            <?php
            $rankColors = ['#E65100','#6E6E73','#5D4037','#6E6E73','#6E6E73'];
            $rankBg     = ['#FFF3E0','#F5F5F7','#EFEBE9','#F5F5F7','#F5F5F7'];
            $maxQty = !empty($topMedicines) ? $topMedicines[0]['total_qty'] : 1;
            foreach($topMedicines as $i => $med): ?>
            <tr>
              <td style="width:40px;">
                <span style="display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:50%;font-size:11px;font-weight:700;background:<?php echo $rankBg[$i]; ?>;color:<?php echo $rankColors[$i]; ?>;"><?php echo $i+1; ?></span>
              </td>
              <td>
                <div style="font-size:13px;font-weight:600;color:#1D1D1F;"><?php echo htmlspecialchars($med['medicine_name']); ?></div>
                <div style="background:#F0F0F5;border-radius:3px;height:3px;margin-top:5px;overflow:hidden;width:80%;"><div style="height:3px;border-radius:3px;background:#0071E3;width:<?php echo round(($med['total_qty']/$maxQty)*100); ?>%;"></div></div>
              </td>
              <td style="font-weight:700;color:#2E7D32;font-size:13px;"><?php echo $med['total_qty']; ?></td>
              <td style="font-weight:600;font-size:13px;"><?php echo formatCurrency($med['revenue']); ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($topMedicines)): ?><tr><td colspan="4" style="text-align:center;padding:32px;color:#6E6E73;font-size:13px;">No sales data this month</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Category Performance -->
      <div class="card anim d4" style="overflow:hidden;">
        <div style="padding:16px 20px 12px;border-bottom:1px solid rgba(0,0,0,0.06);">
          <div style="font-size:14.5px;font-weight:700;color:#1D1D1F;">Category Performance</div>
          <div style="font-size:11.5px;color:#6E6E73;margin-top:1px;">Sales by category this month</div>
        </div>
        <table class="data-table">
          <thead><tr><th>Category</th><th>Items</th><th>Revenue</th><th>Share</th></tr></thead>
          <tbody>
            <?php $totalCatRev=0; $catRows=[];
            while($cat=mysqli_fetch_assoc($categoryResult)){$catRows[]=$cat;$totalCatRev+=$cat['revenue'];}
            foreach($catRows as $cat):
            $share=$totalCatRev>0?round(($cat['revenue']/$totalCatRev)*100):0; ?>
            <tr>
              <td style="font-weight:600;font-size:13px;"><?php echo htmlspecialchars($cat['category']?:'Other'); ?></td>
              <td style="font-size:13px;color:#6E6E73;"><?php echo $cat['count']; ?></td>
              <td style="font-weight:600;font-size:13px;"><?php echo formatCurrency($cat['revenue']); ?></td>
              <td>
                <div style="display:flex;align-items:center;gap:7px;">
                  <span style="font-size:12px;color:#6E6E73;font-weight:500;min-width:28px;"><?php echo $share; ?>%</span>
                  <div style="flex:1;background:#F0F0F5;height:4px;border-radius:4px;overflow:hidden;min-width:40px;"><div style="width:<?php echo $share; ?>%;background:#0071E3;height:4px;border-radius:4px;"></div></div>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Monthly Trend -->
    <div class="card anim d5" style="padding:22px;margin-bottom:30px;">
      <div style="font-size:14.5px;font-weight:700;color:#1D1D1F;margin-bottom:2px;">Monthly Trend</div>
      <div style="font-size:12px;color:#6E6E73;margin-bottom:18px;">Revenue & bill count over last 6 months</div>
      <div style="position:relative;height:240px;"><canvas id="monthlyChart"></canvas></div>
    </div>

  </main>
</div>

<script>
lucide.createIcons();
(function tick(){
  var el=document.getElementById('ttime');
  if(el) el.textContent=new Date().toLocaleTimeString('en-IN',{hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:true});
  setTimeout(tick,1000);
})();

// Chart defaults
Chart.defaults.font.family = "'DM Sans', system-ui, sans-serif";
Chart.defaults.font.size = 11;
Chart.defaults.color = '#6E6E73';

// Daily Revenue
const ctx1 = document.getElementById('revenueChart').getContext('2d');
const grad = ctx1.createLinearGradient(0,0,0,210);
grad.addColorStop(0,'rgba(0,113,227,0.12)');
grad.addColorStop(1,'rgba(0,113,227,0)');
new Chart(ctx1,{type:'line',data:{
  labels:[<?php $l=[];foreach($dailyRevenue as $r)$l[]="'".date('d M',strtotime($r['bill_date']))."'";echo implode(',',$l); ?>],
  datasets:[{data:[<?php $v=[];foreach($dailyRevenue as $r)$v[]=$r['revenue'];echo implode(',',$v); ?>],borderColor:'#0071E3',backgroundColor:grad,tension:0.4,fill:true,pointRadius:4,pointBackgroundColor:'#0071E3',pointBorderColor:'#fff',pointBorderWidth:2}]
},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{grid:{color:'rgba(0,0,0,0.05)'},ticks:{callback:v=>'₹'+v}},x:{grid:{display:false}}}}});

// Payment Doughnut
const ctx2 = document.getElementById('paymentChart').getContext('2d');
new Chart(ctx2,{type:'doughnut',data:{
  labels:[<?php $pl=[];foreach($paymentData as $p)$pl[]="'".$p['payment_method']."'";echo implode(',',$pl)?:"'Cash','Card','UPI'"; ?>],
  datasets:[{data:[<?php $pv=[];foreach($paymentData as $p)$pv[]=$p['total'];echo implode(',',$pv)?:"0,0,0"; ?>],backgroundColor:['#0071E3','#2E7D32','#E65100','#7B1FA2'],borderWidth:2,borderColor:'#fff',hoverOffset:4}]
},options:{responsive:true,maintainAspectRatio:false,cutout:'72%',plugins:{legend:{position:'bottom',labels:{usePointStyle:true,padding:14}},tooltip:{callbacks:{label:c=>(c.label||'')+': ₹'+(c.raw||0).toFixed(2)}}}}});

// Monthly bar+line
<?php
$mL=[];$mR=[];$mC=[];
mysqli_data_seek($monthlyResult,0);
while($row=mysqli_fetch_assoc($monthlyResult)){$mL[]="'".date('M Y',strtotime($row['month'].'-01'))."'";$mR[]=$row['revenue'];$mC[]=$row['bill_count'];}
$mL=array_reverse($mL);$mR=array_reverse($mR);$mC=array_reverse($mC);
?>
const ctx3 = document.getElementById('monthlyChart').getContext('2d');
new Chart(ctx3,{type:'bar',data:{
  labels:[<?php echo implode(',',$mL); ?>],
  datasets:[
    {label:'Revenue',data:[<?php echo implode(',',$mR); ?>],backgroundColor:'rgba(0,113,227,0.15)',borderColor:'#0071E3',borderWidth:1.5,borderRadius:6,yAxisID:'y'},
    {label:'Bill Count',type:'line',data:[<?php echo implode(',',$mC); ?>],borderColor:'#2E7D32',backgroundColor:'transparent',borderWidth:2.5,pointBackgroundColor:'#2E7D32',pointBorderColor:'#fff',pointBorderWidth:2,pointRadius:4,tension:0.3,yAxisID:'y1'}
  ]
},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'top',labels:{usePointStyle:true,padding:16}}},scales:{y:{grid:{color:'rgba(0,0,0,0.05)'},ticks:{callback:v=>'₹'+v}},y1:{display:true,position:'right',grid:{drawOnChartArea:false}},x:{grid:{display:false}}}}});
</script>
</body>
</html>