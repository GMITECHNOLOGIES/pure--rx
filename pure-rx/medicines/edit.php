<?php
require_once '../includes/header.php';

$id = $_GET['id'];
$query = "SELECT * FROM medicines WHERE id=$id";
$result = mysqli_query($conn, $query);
$medicine = mysqli_fetch_assoc($result);

if(!$medicine) {
    header("Location: index.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $medicine_name = mysqli_real_escape_string($conn, $_POST['medicine_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $generic_name = mysqli_real_escape_string($conn, $_POST['generic_name']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $purchase_price = $_POST['purchase_price'];
    $selling_price = $_POST['selling_price'];
    $stock_quantity = $_POST['stock_quantity'];
    $min_stock_level = $_POST['min_stock_level'];
    $batch_no = mysqli_real_escape_string($conn, $_POST['batch_no']);
    $expiry_date = $_POST['expiry_date'];
    $company_name = mysqli_real_escape_string($conn, $_POST['company_name']);
    $rack_no = mysqli_real_escape_string($conn, $_POST['rack_no']);
    
    $query = "UPDATE medicines SET 
              medicine_name='$medicine_name',
              category='$category',
              generic_name='$generic_name',
              brand='$brand',
              purchase_price='$purchase_price',
              selling_price='$selling_price',
              stock_quantity='$stock_quantity',
              min_stock_level='$min_stock_level',
              batch_no='$batch_no',
              expiry_date='$expiry_date',
              company_name='$company_name',
              rack_no='$rack_no'
              WHERE id=$id";
    
    if(mysqli_query($conn, $query)) {
        header("Location: index.php?msg=updated");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<div style="max-width: 800px; margin: 0 auto;">
    <h2 style="margin-bottom: 20px;">Edit Medicine</h2>
    
    <div class="card">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 5px;">Medicine Name *</label>
                    <input type="text" name="medicine_name" value="<?php echo $medicine['medicine_name']; ?>" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px;">Category *</label>
                    <select name="category" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                        <option value="">Select Category</option>
                        <?php
                        $categories = ['Tablet', 'Capsule', 'Syrup', 'Injection', 'Cream', 'Drops', 'Inhaler', 'Other'];
                        foreach($categories as $cat) {
                            $selected = ($cat == $medicine['category']) ? 'selected' : '';
                            echo "<option value='$cat' $selected>$cat</option>";
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px;">Generic Name</label>
                    <input type="text" name="generic_name" value="<?php echo $medicine['generic_name']; ?>" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px;">Brand</label>
                    <input type="text" name="brand" value="<?php echo $medicine['brand']; ?>" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px;">Purchase Price *</label>
                    <input type="number" step="0.01" name="purchase_price" value="<?php echo $medicine['purchase_price']; ?>" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px;">Selling Price *</label>
                    <input type="number" step="0.01" name="selling_price" value="<?php echo $medicine['selling_price']; ?>" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px;">Stock Quantity *</label>
                    <input type="number" name="stock_quantity" value="<?php echo $medicine['stock_quantity']; ?>" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px;">Min Stock Level</label>
                    <input type="number" name="min_stock_level" value="<?php echo $medicine['min_stock_level']; ?>" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px;">Batch No *</label>
                    <input type="text" name="batch_no" value="<?php echo $medicine['batch_no']; ?>" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px;">Expiry Date *</label>
                    <input type="date" name="expiry_date" value="<?php echo $medicine['expiry_date']; ?>" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px;">Company Name</label>
                    <input type="text" name="company_name" value="<?php echo $medicine['company_name']; ?>" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px;">Rack No</label>
                    <input type="text" name="rack_no" value="<?php echo $medicine['rack_no']; ?>" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
            </div>
            
            <div style="margin-top: 20px; text-align: right;">
                <a href="index.php" class="btn btn-danger">Cancel</a>
                <button type="submit" class="btn">Update Medicine</button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>