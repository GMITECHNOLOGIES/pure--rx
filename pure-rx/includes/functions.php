<?php
require_once __DIR__ . '/../config/database.php';

function getTotalMedicines() {
    global $conn;
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM medicines");
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

function getTodaySales() {
    global $conn;
    $today = date('Y-m-d');
    $result = mysqli_query($conn, "SELECT COALESCE(SUM(net_amount), 0) as total FROM bills WHERE bill_date='$today'");
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

function getWeekSales() {
    global $conn;
    $result = mysqli_query($conn, "SELECT COALESCE(SUM(net_amount), 0) as total FROM bills WHERE bill_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

function getMonthSales() {
    global $conn;
    $result = mysqli_query($conn, "SELECT COALESCE(SUM(net_amount), 0) as total FROM bills WHERE MONTH(bill_date) = MONTH(CURDATE()) AND YEAR(bill_date) = YEAR(CURDATE())");
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

function getLowStockCount() {
    global $conn;
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM medicines WHERE stock_quantity <= min_stock_level");
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

function getExpiringCount() {
    global $conn;
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM medicines WHERE expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)");
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

function getExpiredCount() {
    global $conn;
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM medicines WHERE expiry_date < CURDATE()");
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}
?>