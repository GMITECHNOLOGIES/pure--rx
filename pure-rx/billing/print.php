<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$id       = intval($_GET['id']);
$bill     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bills WHERE id=$id"));
$items    = mysqli_query($conn, "SELECT bi.*, m.medicine_name FROM bill_items bi JOIN medicines m ON bi.medicine_id=m.id WHERE bi.bill_id=$id");
$settings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings WHERE id=1"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invoice — <?php echo htmlspecialchars($bill['bill_no']); ?></title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',system-ui,sans-serif;background:#F5F5F7;display:flex;align-items:flex-start;justify-content:center;min-height:100vh;padding:36px 20px;}
@media print{
  body{background:#fff;padding:0;}
  .no-print{display:none!important;}
  .invoice-wrap{box-shadow:none!important;border:none!important;border-radius:0!important;}
}
</style>
</head>
<body>

<!-- Action Buttons -->
<div class="no-print" style="position:fixed;top:20px;right:20px;display:flex;gap:10px;z-index:100;">
  <button onclick="window.print()" style="display:inline-flex;align-items:center;gap:7px;padding:9px 18px;background:#0071E3;color:#fff;font-size:13px;font-weight:600;border:none;border-radius:10px;cursor:pointer;font-family:inherit;">
    <i data-lucide="printer" style="width:14px;height:14px;"></i> Print Invoice
  </button>
  <button onclick="window.close()" style="display:inline-flex;align-items:center;gap:7px;padding:9px 16px;background:#fff;color:#6E6E73;font-size:13px;font-weight:600;border:1px solid rgba(0,0,0,0.1);border-radius:10px;cursor:pointer;font-family:inherit;">
    <i data-lucide="x" style="width:13px;height:13px;"></i> Close
  </button>
</div>

<!-- Invoice -->
<div class="invoice-wrap" style="width:100%;max-width:760px;background:#fff;border-radius:20px;box-shadow:0 4px 32px rgba(0,0,0,0.09);border:1px solid rgba(0,0,0,0.06);overflow:hidden;">

  <!-- Header -->
  <div style="background:#0071E3;padding:30px 36px;">
    <div style="display:flex;align-items:flex-start;justify-content:space-between;">
      <div>
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;">
          <div style="width:42px;height:42px;border-radius:11px;background:rgba(255,255,255,0.18);display:flex;align-items:center;justify-content:center;">
            <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><path d="M12 2v8H4a1 1 0 00-1 1v2a1 1 0 001 1h8v8h2a1 1 0 001-1v-8h8v-2a1 1 0 00-1-1h-8V2h-2a1 1 0 00-1 1z" fill="#fff"/></svg>
          </div>
          <div>
            <div style="font-size:20px;font-weight:700;color:#fff;letter-spacing:-.4px;"><?php echo htmlspecialchars($settings['shop_name']); ?></div>
            <div style="font-size:12px;color:rgba(255,255,255,0.75);">Licensed Pharmacy</div>
          </div>
        </div>
        <div style="font-size:13px;color:rgba(255,255,255,0.8);line-height:1.7;">
          <?php echo htmlspecialchars($settings['address'] ?? ''); ?><br>
          <?php if(!empty($settings['contact'])): ?>📞 <?php echo htmlspecialchars($settings['contact']); ?><?php endif; ?>
          <?php if(!empty($settings['gst_no'])): ?><br>GST: <?php echo htmlspecialchars($settings['gst_no']); ?><?php endif; ?>
        </div>
      </div>
      <div style="text-align:right;">
        <div style="font-size:10.5px;font-weight:600;color:rgba(255,255,255,0.7);text-transform:uppercase;letter-spacing:.8px;margin-bottom:4px;">Invoice</div>
        <div style="font-size:17px;font-weight:700;color:#fff;font-family:'DM Mono',monospace;"><?php echo htmlspecialchars($bill['bill_no']); ?></div>
        <div style="margin-top:10px;font-size:12px;color:rgba(255,255,255,0.8);">Date: <strong style="color:#fff;"><?php echo date('d M Y',strtotime($bill['bill_date'])); ?></strong></div>
        <div style="margin-top:7px;display:inline-block;background:rgba(255,255,255,0.2);color:#fff;font-size:12px;font-weight:600;padding:4px 12px;border-radius:20px;">✓ <?php echo htmlspecialchars($bill['payment_method']); ?></div>
      </div>
    </div>
  </div>

  <!-- Body -->
  <div style="padding:28px 36px;">

    <!-- Customer Info -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:26px;">
      <div style="background:#F5F5F7;border-radius:12px;padding:16px 18px;border:1px solid rgba(0,0,0,0.05);">
        <div style="font-size:10px;font-weight:600;color:#6E6E73;text-transform:uppercase;letter-spacing:.7px;margin-bottom:8px;">Bill To</div>
        <div style="font-size:16px;font-weight:700;color:#1D1D1F;margin-bottom:3px;"><?php echo htmlspecialchars($bill['customer_name']); ?></div>
        <?php if(!empty($bill['customer_phone'])): ?>
          <div style="font-size:13px;color:#6E6E73;">📞 <?php echo htmlspecialchars($bill['customer_phone']); ?></div>
        <?php endif; ?>
      </div>
      <div style="background:#F5F5F7;border-radius:12px;padding:16px 18px;border:1px solid rgba(0,0,0,0.05);">
        <div style="font-size:10px;font-weight:600;color:#6E6E73;text-transform:uppercase;letter-spacing:.7px;margin-bottom:8px;">Bill Details</div>
        <div style="font-size:13px;color:#6E6E73;line-height:1.8;">
          <div>Bill Date: <strong style="color:#1D1D1F;"><?php echo date('d M Y',strtotime($bill['bill_date'])); ?></strong></div>
          <div>Bill No: <strong style="color:#0071E3;font-family:'DM Mono',monospace;font-size:12px;"><?php echo htmlspecialchars($bill['bill_no']); ?></strong></div>
          <div>Payment: <strong style="color:#1D1D1F;"><?php echo htmlspecialchars($bill['payment_method']); ?></strong></div>
        </div>
      </div>
    </div>

    <!-- Items Table -->
    <table style="width:100%;border-collapse:collapse;margin-bottom:22px;">
      <thead>
        <tr style="background:#E3F2FD;">
          <th style="padding:10px 16px;font-size:10px;font-weight:600;color:#0071E3;text-transform:uppercase;letter-spacing:.6px;text-align:left;border-bottom:2px solid #BBDEFB;">#</th>
          <th style="padding:10px 16px;font-size:10px;font-weight:600;color:#0071E3;text-transform:uppercase;letter-spacing:.6px;text-align:left;border-bottom:2px solid #BBDEFB;">Medicine</th>
          <th style="padding:10px 16px;font-size:10px;font-weight:600;color:#0071E3;text-transform:uppercase;letter-spacing:.6px;text-align:center;border-bottom:2px solid #BBDEFB;">Qty</th>
          <th style="padding:10px 16px;font-size:10px;font-weight:600;color:#0071E3;text-transform:uppercase;letter-spacing:.6px;text-align:right;border-bottom:2px solid #BBDEFB;">Unit Price</th>
          <th style="padding:10px 16px;font-size:10px;font-weight:600;color:#0071E3;text-transform:uppercase;letter-spacing:.6px;text-align:right;border-bottom:2px solid #BBDEFB;">Total</th>
        </tr>
      </thead>
      <tbody>
        <?php $sno=1; while($item=mysqli_fetch_assoc($items)): ?>
        <tr style="border-bottom:1px solid rgba(0,0,0,0.05);">
          <td style="padding:12px 16px;font-size:12px;color:#6E6E73;font-family:'DM Mono',monospace;"><?php echo $sno++; ?></td>
          <td style="padding:12px 16px;font-size:14px;font-weight:500;color:#1D1D1F;"><?php echo htmlspecialchars($item['medicine_name']); ?></td>
          <td style="padding:12px 16px;text-align:center;">
            <span style="background:#E3F2FD;color:#0071E3;font-size:12px;font-weight:600;padding:3px 10px;border-radius:20px;"><?php echo $item['quantity']; ?></span>
          </td>
          <td style="padding:12px 16px;text-align:right;font-size:13px;color:#6E6E73;font-family:'DM Mono',monospace;">₹<?php echo number_format($item['price'],2); ?></td>
          <td style="padding:12px 16px;text-align:right;font-size:14px;font-weight:700;color:#1D1D1F;font-family:'DM Mono',monospace;">₹<?php echo number_format($item['total'],2); ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <!-- Totals -->
    <div style="display:flex;justify-content:flex-end;margin-bottom:26px;">
      <div style="width:280px;">
        <div style="display:flex;justify-content:space-between;padding:9px 14px;border-bottom:1px solid rgba(0,0,0,0.06);">
          <span style="font-size:13px;color:#6E6E73;">Subtotal</span>
          <span style="font-size:13px;font-weight:600;color:#1D1D1F;font-family:'DM Mono',monospace;">₹<?php echo number_format($bill['total_amount'],2); ?></span>
        </div>
        <?php if($bill['discount'] > 0): ?>
        <div style="display:flex;justify-content:space-between;padding:9px 14px;border-bottom:1px solid rgba(0,0,0,0.06);">
          <span style="font-size:13px;color:#6E6E73;">Discount</span>
          <span style="font-size:13px;font-weight:600;color:#C62828;font-family:'DM Mono',monospace;">-₹<?php echo number_format($bill['discount'],2); ?></span>
        </div>
        <?php endif; ?>
        <div style="display:flex;justify-content:space-between;padding:13px 14px;background:#E3F2FD;border-radius:10px;margin-top:4px;border:1px solid #BBDEFB;">
          <span style="font-size:15px;font-weight:700;color:#1D1D1F;">Grand Total</span>
          <span style="font-size:18px;font-weight:700;color:#0071E3;font-family:'DM Mono',monospace;">₹<?php echo number_format($bill['net_amount'],2); ?></span>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <div style="text-align:center;padding-top:22px;border-top:1px dashed rgba(0,0,0,0.1);">
      <div style="font-size:15px;font-weight:600;color:#1D1D1F;margin-bottom:4px;">Thank you for your visit! 🙏</div>
      <div style="font-size:12px;color:#6E6E73;margin-bottom:12px;">We hope you feel better soon. Visit us again!</div>
      <div style="display:inline-block;background:#F5F5F7;border:1px solid rgba(0,0,0,0.07);border-radius:8px;padding:7px 16px;font-size:11px;color:#6E6E73;font-family:'DM Mono',monospace;">*** Computer Generated Invoice — No Signature Required ***</div>
    </div>
  </div>
</div>
<script>lucide.createIcons();</script>
</body>
</html>