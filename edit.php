<?php include 'config.php'; ?>

<?php
$id = mysqli_real_escape_string($conn, $_GET['id']);
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $id"));

// Check if product exists
if (!$product) {
    header('Location: index.php');
    exit;
}

// Get product types
$types = mysqli_query($conn, "SELECT * FROM product_types ORDER BY type_name");

if (isset($_POST['update'])) {
    $product_type_id = mysqli_real_escape_string($conn, $_POST['product_type_id']);
    $brand_id = mysqli_real_escape_string($conn, $_POST['brand_id']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Handle image update
    $picture = $product['picture'];
    if ($_FILES['picture']['error'] == 0) {
        // Validate image type
        $allowed = array('jpg', 'jpeg', 'png', 'gif');
        $ext = strtolower(pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            if ($picture && file_exists($upload_dir . $picture)) {
                unlink($upload_dir . $picture);
            }
            $picture = time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['picture']['tmp_name'], $upload_dir . $picture);
        }
    }
    
    $sql = "UPDATE products SET 
            product_type_id = '$product_type_id',
            brand_id = '$brand_id',
            product_name = '$product_name',
            description = '$description',
            picture = '$picture'
            WHERE id = $id";
    
    mysqli_query($conn, $sql);
    header('Location: index.php');
}

// Get all brands for JavaScript
$all_brands = mysqli_query($conn, "SELECT * FROM brands ORDER BY brand_name");
$brands_array = [];
while ($b = mysqli_fetch_assoc($all_brands)) {
    $brands_array[] = $b;
}
?>

<html>
<body>
    <h2>EDIT PRODUCT</h2>
    
    <form method="post" enctype="multipart/form-data">
        Product Name: <input type="text" name="product_name" value="<?php echo htmlspecialchars($product['product_name']); ?>" required><br><br>
        
        Product Type:
        <select name="product_type_id" id="product_type" required>
            <option value="">Select Type</option>
            <?php 
            mysqli_data_seek($types, 0);
            while ($type = mysqli_fetch_assoc($types)): 
                $selected = ($type['id'] == $product['product_type_id']) ? 'selected' : '';
            ?>
                <option value="<?php echo $type['id']; ?>" <?php echo $selected; ?>><?php echo $type['type_name']; ?></option>
            <?php endwhile; ?>
        </select><br><br>
        
        Brand:
        <select name="brand_id" id="brand" required>
            <option value="">Select Brand</option>
            <?php
            // Show only current product type brands initially
            $brands = mysqli_query($conn, "SELECT * FROM brands WHERE product_type_id = " . $product['product_type_id'] . " ORDER BY brand_name");
            while ($brand = mysqli_fetch_assoc($brands)):
                $selected = ($brand['id'] == $product['brand_id']) ? 'selected' : '';
            ?>
                <option value="<?php echo $brand['id']; ?>" <?php echo $selected; ?>><?php echo $brand['brand_name']; ?></option>
            <?php endwhile; ?>
        </select><br><br>
        
        Description:<br>
        <textarea name="description" rows="4" cols="40"><?php echo htmlspecialchars($product['description']); ?></textarea><br><br>
        
        <?php if ($product['picture'] && file_exists($upload_dir . $product['picture'])): ?>
            Current Picture: <img src="<?php echo $upload_dir . $product['picture']; ?>" width="100"><br><br>
        <?php endif; ?>
        
        New Picture (leave empty to keep current): <input type="file" name="picture" accept="image/*"><br><br>
        
        <input type="submit" name="update" value="UPDATE PRODUCT">
        <a href="index.php">CANCEL</a>
    </form>

    <script>
    // Store current brand ID
    var current_brand = <?php echo $product['brand_id']; ?>;
    
    // Store all brands from PHP
    var all_brands = [
        <?php foreach($brands_array as $b): ?>
        { id: <?php echo $b['id']; ?>, name: "<?php echo addslashes($b['brand_name']); ?>", type_id: <?php echo $b['product_type_id']; ?> },
        <?php endforeach; ?>
    ];
    
    document.getElementById('product_type').onchange = function() {
        var type_id = this.value;
        var brandSelect = document.getElementById('brand');
        var current_type = <?php echo $product['product_type_id']; ?>;
        
        // Clear current options
        brandSelect.innerHTML = '<option value="">Select Brand</option>';
        
        if (type_id) {
            // Add filtered brands
            for(var i = 0; i < all_brands.length; i++) {
                if(all_brands[i].type_id == type_id) {
                    var option = document.createElement('option');
                    option.value = all_brands[i].id;
                    option.text = all_brands[i].name;
                    
                    // Check if this was the previously selected brand
                    if(all_brands[i].id == current_brand && type_id == current_type) {
                        option.selected = true;
                    }
                    brandSelect.appendChild(option);
                }
            }
        }
    };
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>