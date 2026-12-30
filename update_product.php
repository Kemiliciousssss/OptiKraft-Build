<?php
// update_product.php (repaired with prepared statement + image_url preservation)
include("admin_check.php");
include("db_connect.php");

if (!isset($_POST['submit'])) {
    header("Location: admin_products.php");
    exit();
}

$product_id = (int)($_POST['product_id'] ?? 0);
$sku        = trim($_POST['sku'] ?? '');
$name       = trim($_POST['name'] ?? '');
$category   = trim($_POST['category'] ?? '');
$price      = (float)($_POST['price'] ?? 0);
$stock_qty  = max(0, (int)($_POST['stock_qty'] ?? 0));
$image_url  = trim($_POST['image_url'] ?? '');

try {
    $stmt = mysqli_prepare(
        $conn,
        "UPDATE products SET sku = ?, name = ?, category = ?, price = ?, stock_qty = ?, image_url = ? WHERE product_id = ?"
    );
    mysqli_stmt_bind_param($stmt, "sssdisi", $sku, $name, $category, $price, $stock_qty, $image_url, $product_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: admin_products.php");
    exit();
} catch (mysqli_sql_exception $e) {
    echo "Error updating product: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "<br>";
    echo "<a href='admin_products.php'>Go Back</a>";
}

mysqli_close($conn);