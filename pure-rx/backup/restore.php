<?php
require_once '../includes/header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['backup_file'])) {
    $file = $_FILES['backup_file']['tmp_name'];
    
    if(is_uploaded_file($file)) {
        // Read SQL file
        $sql = file_get_contents($file);
        
        // Split SQL by semicolon
        $queries = explode(';', $sql);
        
        // Start transaction
        mysqli_begin_transaction($conn);
        
        try {
            // Disable foreign key checks
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
            
            // Get all tables and drop them
            $tables_result = mysqli_query($conn, "SHOW TABLES");
            while($table = mysqli_fetch_row($tables_result)) {
                mysqli_query($conn, "DROP TABLE IF EXISTS $table[0]");
            }
            
            // Execute each query
            foreach($queries as $query) {
                $query = trim($query);
                if(!empty($query)) {
                    if(!mysqli_query($conn, $query)) {
                        throw new Exception("Error executing query: " . mysqli_error($conn));
                    }
                }
            }
            
            // Enable foreign key checks
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");
            
            mysqli_commit($conn);
            $_SESSION['success'] = "Database restored successfully!";
            header("Location: export.php?msg=restored");
            exit();
            
        } catch(Exception $e) {
            mysqli_rollback($conn);
            $_SESSION['error'] = "Error restoring database: " . $e->getMessage();
            header("Location: export.php?error=restore_failed");
            exit();
        }
    } else {
        $_SESSION['error'] = "Error uploading file";
        header("Location: export.php?error=upload_failed");
        exit();
    }
} else {
    header("Location: export.php");
    exit();
}
?>