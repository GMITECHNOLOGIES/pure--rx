<?php
require_once '../includes/header.php';

$id = $_GET['id'];

// Check if medicine is used in any bill
$check_query = "SELECT * FROM bill_items WHERE medicine_id=$id";
$check_result = mysqli_query($conn, $check_query);

if(mysqli_num_rows($check_result) > 0) {
    $_SESSION['error'] = "Cannot delete medicine as it has sales records!";
    header("Location: index.php");
    exit();
}

$query = "DELETE FROM medicines WHERE id=$id";
if(mysqli_query($conn, $query)) {
    header("Location: index.php?msg=deleted");
} else {
    header("Location: index.php?error=delete_failed");
}
exit();
?>