<?php
include("admin_check.php");
include("db_connect.php");

$product_id = (int)$_GET['product_id'];
$sql = "DELETE FROM products WHERE product_id = $product_id";
if (mysqli_query($conn, $sql)){
    header("Location: admin_products.php");
    exit();
}else{
    echo "Error deleting product: ";
    echo "<a href='admin_products.php'>Go Back</a>";
}

mysqli_close($conn);
?>