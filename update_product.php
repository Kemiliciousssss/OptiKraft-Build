<?php
include("admin_check.php");
include("db_connect.php");

if (isset($_POST['submit'])) {
    $product_id = (int)$_POST['product_id'];
    $sku = mysqli_real_escape_string($conn, test_input($_POST['sku']));
    $name = mysqli_real_escape_string($conn, test_input($_POST['name']));
    $category = mysqli_real_escape_string($conn, test_input($_POST['category']));
    $price = (float)$_POST['price'];
    $stock_qty = (int)$_POST['stock_qty'];

    $sql = "UPDATE products SET sku= '$sku', name='$name', category='$category', price=$price, stock_qty=$stock_qty WHERE product_id=$product_id";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin_products.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
mysqli_close($conn);
?>