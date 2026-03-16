<?php include 'config.php'; ?>

<?php
$id = mysqli_real_escape_string($conn, $_GET['id']);

// Get picture name first
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT picture FROM products WHERE id = $id"));

if ($product) {
    // Delete picture file if exists
    if ($product['picture'] && file_exists($upload_dir . $product['picture'])) {
        unlink($upload_dir . $product['picture']);
    }

    // Delete product from database
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
}

header('Location: index.php');
?>