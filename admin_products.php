<?php
include("admin_check.php");
include("db_connect.php");

$sql = "SELECT * FROM products ORDER BY product_id ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - Products</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php include("admin_nav.php"); ?>
    <main class="container section">
        <div class="section-title">
            <h1 class="page-title">Manage Products, Services &amp; Capacity</h1>
            <a href="add_product.php" class="primary-btn btn-sm">+ Add New Product</a>
        </div>
        <div class="table-wrap">
            <table class="electro-table">
                <tr>
                    <th>Edit</th>
                    <th>Delete</th>
                    <th>SKU</th>
                    <th>Product / Service Name</th>
                    <th>Category</th>
                    <th>Price (RM)</th>
                    <th>Capacity / Stock</th>
                </tr>
                <?php
                while ($row = mysqli_fetch_array($result)) {
                    echo "<tr>";
                    echo "<td><a class='red-link' href='edit_product.php?product_id=" . $row['product_id'] . "'>Edit</a></td>";
                    echo "<td><a class='red-link' href='delete_product.php?product_id=" . $row['product_id'] . "' onclick=\"return confirm('Delete this item?');\">Delete</a></td>";
                    echo "<td><strong>" . $row['sku'] . "</strong></td>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['category'] . "</td>";
                    echo "<td>RM " . number_format($row['price'], 2) . "</td>";
                    echo "<td><strong>" . $row['stock_qty'] . "</strong></td>";
                    echo "</tr>";
                }
                ?>
            </table>
        </div>
    </main>
</body>

</html>
<?php
mysqli_free_result($result);
mysqli_close($conn);
?>  