<?php
require_once '../includes/header.php';

if(isset($_POST['backup'])) {
    // Generate backup filename
    $filename = 'pure_rx_backup_' . date('Y-m-d_H-i-s') . '.sql';
    
    // Get all table names
    $tables = array();
    $result = mysqli_query($conn, "SHOW TABLES");
    while($row = mysqli_fetch_row($result)) {
        $tables[] = $row[0];
    }
    
    $sql = "-- Pure Rx Database Backup\n";
    $sql .= "-- Generated on: " . date('Y-m-d H:i:s') . "\n\n";
    
    // Loop through tables
    foreach($tables as $table) {
        // Get create table syntax
        $result = mysqli_query($conn, "SHOW CREATE TABLE $table");
        $row = mysqli_fetch_row($result);
        $sql .= "\n\n" . $row[1] . ";\n\n";
        
        // Get table data
        $result = mysqli_query($conn, "SELECT * FROM $table");
        $num_fields = mysqli_num_fields($result);
        
        while($row = mysqli_fetch_row($result)) {
            $sql .= "INSERT INTO $table VALUES(";
            for($j=0; $j<$num_fields; $j++) {
                $row[$j] = addslashes($row[$j]);
                $row[$j] = str_replace("\n","\\n", $row[$j]);
                if(isset($row[$j])) {
                    $sql .= '"'.$row[$j].'"';
                } else {
                    $sql .= '""';
                }
                if($j < ($num_fields-1)) {
                    $sql .= ',';
                }
            }
            $sql .= ");\n";
        }
    }
    
    // Set headers for download
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="'.$filename.'"');
    echo $sql;
    exit();
}
?>

<div style="max-width: 600px; margin: 0 auto;">
    <h2 style="margin-bottom: 20px;">Database Backup</h2>
    
    <div class="card">
        <h3 style="margin-bottom: 15px;">Export Database</h3>
        <p style="margin-bottom: 20px;">Download a complete backup of your database including all tables and data.</p>
        
        <form method="POST">
            <button type="submit" name="backup" class="btn" style="padding: 12px 25px; font-size: 16px;">⬇️ Download Backup</button>
        </form>
    </div>
    
    <div class="card">
        <h3 style="margin-bottom: 15px;">Restore Database</h3>
        <p style="margin-bottom: 20px; color: #e74c3c;">Warning: This will overwrite your current database!</p>
        
        <form action="restore.php" method="POST" enctype="multipart/form-data">
            <div style="margin-bottom: 15px;">
                <input type="file" name="backup_file" accept=".sql" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure? This will overwrite all current data!')">⬆️ Restore Backup</button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>