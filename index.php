<?php include 'config.php'; ?>
<html>
<body>
    <h2>PRODUCT MANAGEMENT SYSTEM</h2>
    <a href="create.php">[ ADD NEW PRODUCT ]</a>
    <br><br>
    
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>PICTURE</th>
            <th>PRODUCT NAME</th>
            <th>PRODUCT TYPE</th>
            <th>BRAND</th>
            <th>DESCRIPTION</th>
            <th>ACTIONS</th>
        </tr>
        
        <?php
        $sql = "SELECT p.*, pt.type_name, b.brand_name 
                FROM products p
                LEFT JOIN product_types pt ON p.product_type_id = pt.id
                LEFT JOIN brands b ON p.brand_id = b.id
                ORDER BY p.id DESC";
                
        $result = mysqli_query($conn, $sql);
        
        while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td>
                    <?php if ($row['picture'] && file_exists($upload_dir . $row['picture'])): ?>
                        <img src="<?php echo $upload_dir . $row['picture']; ?>" width="60">
                    <?php else: ?>
                        No Image
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                <td><?php echo $row['type_name']; ?></td>
                <td><?php echo $row['brand_name']; ?></td>
                <td><?php echo htmlspecialchars($row['description']); ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>">EDIT</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this product?')">DELETE</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
<?php mysqli_close($conn); ?>