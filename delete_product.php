<?php
include("admin_check.php");
include("db_connect.php");

if (!isset($_GET['product_id']) || !is_numeric($_GET['product_id'])) {
    header("Location: admin_products.php");
    exit();
}

$product_id = (int)$_GET['product_id'];

try {
    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE product_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: admin_products.php");
    exit();
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1451) {
        echo "Cannot delete this product because it is already linked to existing orders in order_items. Set its stock to 0 instead.<br>";
    } else {
        echo "Error deleting product: " . htmlspecialchars($e->getMessage()) . "<br>";
    }
    echo "<a href='admin_products.php'>Go Back</a>";
}

mysqli_close($conn);
