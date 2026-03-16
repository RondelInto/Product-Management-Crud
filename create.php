<?php include 'config.php'; ?>

<?php
// Get product types for dropdown
$types = mysqli_query($conn, "SELECT * FROM product_types ORDER BY type_name");

if (isset($_POST['submit'])) {
    $product_type_id = mysqli_real_escape_string($conn, $_POST['product_type_id']);
    $brand_id = mysqli_real_escape_string($conn, $_POST['brand_id']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Image upload with validation
    $picture = '';
    if ($_FILES['picture']['error'] == 0) {
        // Validate image type
        $allowed = array('jpg', 'jpeg', 'png', 'gif');
        $ext = strtolower(pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $picture = time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['picture']['tmp_name'], $upload_dir . $picture);
        }
    }
    
    $sql = "INSERT INTO products (product_type_id, brand_id, product_name, description, picture) 
            VALUES ('$product_type_id', '$brand_id', '$product_name', '$description', '$picture')";
    
    mysqli_query($conn, $sql);
    header('Location: index.php');
}
?>

<html>
<body>
    <h2>ADD NEW PRODUCT</h2>
    
    <form method="post" enctype="multipart/form-data">
        Product Name: <input type="text" name="product_name" required><br><br>
        
        Product Type:
        <select name="product_type_id" id="product_type" required>
            <option value="">Select Type</option>
            <?php while ($type = mysqli_fetch_assoc($types)): ?>
                <option value="<?php echo $type['id']; ?>"><?php echo $type['type_name']; ?></option>
            <?php endwhile; ?>
        </select><br><br>
        
        Brand:
        <select name="brand_id" id="brand" required>
            <option value="">Select Type First</option>
        </select><br><br>
        
        Description:<br>
        <textarea name="description" rows="4" cols="40"></textarea><br><br>
        
        Picture: <input type="file" name="picture" accept="image/*"><br><br>
        
        <input type="submit" name="submit" value="SAVE PRODUCT">
        <a href="index.php">CANCEL</a>
    </form>
    
    <script>
    // Get all brands from PHP
    var brands = [
        <?php
        $brands = mysqli_query($conn, "SELECT * FROM brands ORDER BY brand_name");
        while ($b = mysqli_fetch_assoc($brands)) {
            echo "{id: " . $b['id'] . ", name: '" . addslashes($b['brand_name']) . "', type_id: " . $b['product_type_id'] . "},";
        }
        ?>
    ];
    
    document.getElementById('product_type').onchange = function() {
        var type_id = this.value;
        var brandSelect = document.getElementById('brand');
        
        brandSelect.innerHTML = '<option value="">Select Brand</option>';
        
        if (type_id) {
            for(var i = 0; i < brands.length; i++) {
                if(brands[i].type_id == type_id) {
                    var option = document.createElement('option');
                    option.value = brands[i].id;
                    option.text = brands[i].name;
                    brandSelect.appendChild(option);
                }
            }
        }
    };
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>