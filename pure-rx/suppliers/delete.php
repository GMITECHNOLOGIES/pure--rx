<?php
require_once '../includes/header.php';

$id = $_GET['id'];

// Check if supplier has purchases
$check_query = "SELECT * FROM purchases WHERE supplier_id=$id";
$check_result = mysqli_query($conn, $check_query);

if(mysqli_num_rows($check_result) > 0) {
    $_SESSION['error'] = "Cannot delete supplier as they have purchase records!";
    header("Location: index.php");
    exit();
}

$query = "DELETE FROM suppliers WHERE id=$id";
if(mysqli_query($conn, $query)) {
    header("Location: index.php?msg=deleted");
} else {
    header("Location: index.php?error=delete_failed");
}
exit();
?>