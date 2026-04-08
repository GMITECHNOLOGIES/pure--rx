<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
    $bill_no        = mysqli_real_escape_string($conn,$_POST['bill_no']);
    $customer_name  = mysqli_real_escape_string($conn,$_POST['customer_name']);
    $customer_phone = mysqli_real_escape_string($conn,$_POST['customer_phone']??'');
    $payment_method = mysqli_real_escape_string($conn,$_POST['payment_method']);
    $discount       = floatval($_POST['discount']??0);
    $bill_date      = date('Y-m-d');

    // Calculate totals from items
    $items = $_POST['items']??[];
    $total_amount = 0;
    foreach($items as $item){
        $total_amount += floatval($item['price']) * intval($item['quantity']);
    }
    $net_amount = max(0, $total_amount - $discount);

    mysqli_begin_transaction($conn);
    try {
        $q = "INSERT INTO bills (bill_no,customer_name,customer_phone,total_amount,discount,net_amount,payment_method,bill_date)
              VALUES ('$bill_no','$customer_name','$customer_phone','$total_amount','$discount','$net_amount','$payment_method','$bill_date')";
        if(!mysqli_query($conn,$q)) throw new Exception("Error inserting bill: ".mysqli_error($conn));
        $bill_id = mysqli_insert_id($conn);

        foreach($items as $item){
            $mid   = intval($item['medicine_id']);
            $qty   = intval($item['quantity']);
            $price = floatval($item['price']);
            $total = $price * $qty;
            if(!mysqli_query($conn,"INSERT INTO bill_items (bill_id,medicine_id,quantity,price,total) VALUES ('$bill_id','$mid','$qty','$price','$total')"))
                throw new Exception("Error inserting item");
            if(!mysqli_query($conn,"UPDATE medicines SET stock_quantity=stock_quantity-$qty WHERE id=$mid"))
                throw new Exception("Error updating stock");
        }
        mysqli_commit($conn);
        header("Location: print.php?id=$bill_id");
        exit();
    } catch(Exception $e){
        mysqli_rollback($conn);
        $_SESSION['error'] = "Error saving bill: ".$e->getMessage();
        header("Location: create.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}